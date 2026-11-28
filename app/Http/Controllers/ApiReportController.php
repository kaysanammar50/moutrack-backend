<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReportModel;

class ApiReportController extends Controller
{
    // Lihat semua laporan untuk gunung tertentu
    public function byGunung($gunung_id)
    {
        $data = ReportModel::where('gunung_id', $gunung_id)
            ->with('user:id_user,name') // 🛡️ FIX: PK = id_user, bukan id
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Tambah laporan baru (harus login)
    public function store(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'jalur_id' => 'nullable|exists:jalurs,id',
            'deskripsi' => 'required|string|min:5',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // 🛡️ FIX: Log lebih ringkas, jangan log seluruh request dan user object
        \Illuminate\Support\Facades\Log::info('📥 Report Request', [
            'user_id' => $request->user()->id_user,
            'gunung_id' => $request->gunung_id,
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan_user', 'public');
        }

        // 🛡️ ANTI-SPAM: Mencegah user mengirim laporan duplikat dalam waktu singkat (3 menit)
        $isDuplicate = ReportModel::where('user_id', $request->user()->id_user)
            ->where('gunung_id', $request->gunung_id)
            ->where('laporan', $request->deskripsi)
            ->where('created_at', '>=', now()->subMinutes(3))
            ->exists();

        if ($isDuplicate) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah mengirim laporan yang sama baru-selesai. Silakan tunggu sebentar.'
            ], 429);
        }

        $report = ReportModel::create([
            'user_id'   => $request->user()->id_user,
            'gunung_id' => $request->gunung_id,
            'jalur_id'  => $request->jalur_id,
            'laporan'   => $request->deskripsi,
            'foto'      => $fotoPath,
            'status'    => 'pending',
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dikirim dan menunggu verifikasi',
            'data' => $report
        ]);
    }

    // Get Verified Reports for Map
    public function getVerifiedReports($gunung_id)
    {
        $reports = ReportModel::where('gunung_id', $gunung_id)
            ->where('status', 'verified') // Only verified reports
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('user:id_user,name') // 🛡️ FIX: PK = id_user
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $reports->map(function ($rpt) {
            return [
                'id' => $rpt->id,
                'user' => $rpt->user ? $rpt->user->name : 'Pendaki',
                'description' => $rpt->laporan,
                'lat' => (double)$rpt->latitude,
                'lng' => (double)$rpt->longitude,
                'photo' => $rpt->photo_url,
                'created_at' => $rpt->created_at->diffForHumans(),
                'type' => 'user_report' // To distinguish from official checkpoints
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
