<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HikerManifest;
use App\Models\User;
use App\Models\ClimbingHistoryModel;
use App\Services\AlertDispatcher;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ApiManifestController extends Controller
{
    private $alertDispatcher;

    public function __construct(AlertDispatcher $alertDispatcher)
    {
        $this->alertDispatcher = $alertDispatcher;
    }

    /**
     * Submit new manifest from Mobile App.
     * Status starts as 'booked' — actual check-in is done by officer at POS.
     */
    public function store(Request $request)
    {
        $request->validate([
            'gunung_id'         => 'required|exists:gunungs,id',
            'jalur_id'          => 'nullable|exists:jalurs,id',
            'group_size'        => 'required|integer|min:1|max:100',
            'expected_return_at'=> 'required|string',
            'emergency_contact' => 'required|string|max:255',
            'equipment_list'    => 'nullable|json',
            'notes'             => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();

        // Tolak jika user sudah punya manifest aktif untuk menghindari duplikasi
        $existingActive = HikerManifest::where('user_id', $user->id_user)
            ->activeStatus()
            ->exists();

        if ($existingActive) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki pendakian aktif. Selesaikan atau batalkan dulu sebelum daftar ulang.',
            ], 409);
        }

        $bookingCode = 'MNT-' . strtoupper(Str::random(6));

        try {
            $expectedReturn = Carbon::parse($request->expected_return_at);
            if ($expectedReturn->isPast()) {
                $expectedReturn = now()->addHours(24);
            }
        } catch (\Exception $e) {
            $expectedReturn = now()->addHours(intval($request->expected_return_at) ?: 24);
        }

        $manifest = HikerManifest::create([
            'user_id'           => $user->id_user,
            'gunung_id'         => $request->gunung_id,
            'jalur_id'          => $request->filled('jalur_id') ? (int) $request->jalur_id : null,
            'booking_code'      => $bookingCode,
            'group_size'        => $request->group_size,
            'emergency_contact' => $request->emergency_contact,
            'expected_return_at'=> $expectedReturn,
            'status'            => 'booked',
            'check_in_at'       => null,
            'equipment_list'    => $request->equipment_list,
            'equipment_status'  => 'pending',
            'notes'             => $request->notes,
        ]);

        // Notify officer that a NEW BOOKING was submitted (not check-in yet)
        // Officer will verify at the physical POS and mark as 'hiking'
        try {
            $this->alertDispatcher->notifyOfficerOfNewBooking($user->id_user, $request->gunung_id, $bookingCode);
        } catch (\Exception $e) {
            Log::warning('Failed to notify officer of new booking: ' . $e->getMessage());
        }

        Log::info('Manifest submitted via API', [
            'user'     => $user->name,
            'code'     => $bookingCode,
            'gunung'   => $request->gunung_id,
            'group'    => $request->group_size,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Manifest berhasil didaftarkan. Tunjukkan kode booking ke petugas pos!',
            'data'    => array_merge($manifest->load(['gunung:id,nama_gunung', 'jalur:id,nama_jalur'])->toArray(), [
                'booking_code' => $bookingCode,
            ]),
        ], 201);
    }

    /**
     * Get active manifest for current user.
     */
    public function active()
    {
        $user     = auth()->user();
        $manifest = HikerManifest::where('user_id', $user->id_user)
            ->activeStatus()
            ->with(['gunung:id,nama_gunung,lokasi', 'jalur:id,nama_jalur'])
            ->latest()
            ->first();

        return response()->json([
            'success' => true,
            'data'    => $manifest,
        ]);
    }

    /**
     * Check-out from mobile app.
     */
    public function checkOut(Request $request)
    {
        $user = auth()->user();

        // ✅ OPTIONAL validation - backward compatible dengan app lama
        $validated = $request->validate([
            'total_distance_km' => 'nullable|numeric|min:0|max:999',
            'elevation_gain_m' => 'nullable|integer|min:0|max:9999',
            'max_altitude_m' => 'nullable|integer|min:0|max:9999',
            'duration_minutes' => 'nullable|integer|min:0|max:99999',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function() use ($user, $request, $validated) {
            $manifest = HikerManifest::where('user_id', $user->id_user)
                ->activeStatus()
                ->orderByRaw("CASE status WHEN 'hiking' THEN 1 WHEN 'overdue' THEN 2 ELSE 3 END")
                ->latest()
                ->lockForUpdate() // Cegah race condition
                ->first();

            if (!$manifest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada pendakian aktif yang ditemukan.',
                ], 404);
            }

            $manifest->update([
                'status'       => 'completed',
                'check_out_at' => now(),
            ]);

            // ✅ Hapus SignalPoint (Live Location Radar) agar pendaki hilang dari peta
            \App\Models\SignalPoint::where('user_id', $user->id_user)->delete();

            // ✅ SYNC KE ClimbingHistoryModel agar muncul di Profile
            // Gunakan manifest_id atau kriteria yang lebih ketat untuk mencegah duplikasi
            $historyExists = ClimbingHistoryModel::where('user_id', $user->id_user)
                ->where('gunung_id', $manifest->gunung_id)
                ->where('tanggal_pendakian', $manifest->check_in_at ? Carbon::parse($manifest->check_in_at)->format('Y-m-d') : now()->format('Y-m-d'))
                ->exists();

            if (!$historyExists) {
                ClimbingHistoryModel::create([
                    'user_id'            => $user->id_user,
                    'gunung_id'          => $manifest->gunung_id,
                    'tanggal_pendakian'  => $manifest->check_in_at ? Carbon::parse($manifest->check_in_at)->format('Y-m-d') : now()->format('Y-m-d'),
                    'status'             => 'success',
                    'total_distance_km'  => $validated['total_distance_km'] ?? null,
                    'elevation_gain_m'   => $validated['elevation_gain_m'] ?? null,
                    'max_altitude_m'     => $validated['max_altitude_m'] ?? null,
                    'duration_minutes'   => $validated['duration_minutes'] ?? null,
                    'catatan'            => 'Check-out otomatis dari aplikasi',
                ]);
                Log::info('ClimbingHistoryModel created from manifest check-out', [
                    'manifest_id' => $manifest->id, 
                    'user' => $user->id_user,
                    'stats' => $validated
                ]);
            }

            Log::info('Manifest checked out', ['manifest_id' => $manifest->id, 'user' => $user->id_user]);

            return response()->json([
                'success' => true,
                'message' => 'Check-out berhasil. Terima kasih telah mendaki dengan aman!',
            ]);
        });
    }
}
