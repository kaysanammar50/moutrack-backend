<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SignalPoint;
use App\Services\AlertDispatcher;

class ApiSignalController extends Controller
{
    private $alertDispatcher;

    public function __construct(AlertDispatcher $alertDispatcher)
    {
        $this->alertDispatcher = $alertDispatcher;
    }

    /**
     * Get Signal Heatmap for a specific mountain
     */
    public function index($gunung_id)
    {
        // Return latest position per user to keep payload small (real-time monitoring use-case).
        $latestSignalsSub = SignalPoint::selectRaw('user_id, MAX(id) as max_id')
            ->where('gunung_id', $gunung_id)
            ->groupBy('user_id');

        $signals = SignalPoint::joinSub($latestSignalsSub, 'latest', function ($join) {
                $join->on('signal_points.id', '=', 'latest.max_id');
            })
            ->with(['user:id_user,name,gender,avatar,profile_photo_path,hiking_level,role', 'jalur:id,nama_jalur'])
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Signal points loaded.',
            'data' => $signals
        ]);
    }

    /**
     * Store new signal/location point (Heatmap & Last Seen)
     */
    public function store(Request $request)
    {
        // 🛡️ FIX: Logging dikurangi — jangan log seluruh $request->all() di production
        \Illuminate\Support\Facades\Log::info('SIGNAL_TRACKING', [
            'user' => auth()->user()->id_user,
            'gunung_id' => $request->gunung_id,
        ]);

        $request->validate([
            'gunung_id' => 'required|integer|min:1',
            'jalur_id' => 'nullable',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'signal_strength' => 'required|integer|min:0|max:5',
            'altitude' => 'nullable|numeric',
            'accuracy' => 'nullable|integer|min:0|max:10000',
            'battery_level' => 'nullable|integer|min:0|max:100',
            'provider' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
        ]);

        $signal = SignalPoint::create([
            'user_id' => auth()->user()->id_user, // FIX: Pakai id_user (bukan id)
            'gunung_id' => $request->gunung_id,
            'jalur_id' => $request->jalur_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'altitude' => $request->altitude,
            'accuracy' => $request->accuracy,
            'battery_level' => $request->battery_level,
            'status' => $request->status ?? 'active', // FIX: Fallback to 'active' to avoid NOT NULL violation
            'provider' => $request->provider,
            'signal_strength' => $request->signal_strength,
        ]);

        // Trigger real-time notifications for critical statuses
        $this->triggerStatusNotifications(auth()->user()->id_user, $request->gunung_id, $request->status);

        return response()->json([
            'success' => true,
            'message' => 'Signal point recorded.',
            'data' => $signal
        ], 201);
    }

    /**
     * Trigger real-time notifications based on signal status
     */
    private function triggerStatusNotifications($userId, $gunungId, $status)
    {
        if (!$status || $status === 'active') return;

        switch (strtoupper($status)) {
            case 'CHECK_IN':
                $this->alertDispatcher->notifyOfficerOfCheckIn($userId, $gunungId);
                break;
            case 'SOS':
                $this->alertDispatcher->escalateToSAR($userId, "Sinyal darurat terdeteksi via tracking telemetry.");
                break;
        }
    }

    /**
     * Get Last Seen location of a specific user
     * 🛡️ FIX: Hanya staff (admin/officer/sar) yang boleh lihat lokasi user lain
     */
    public function lastSeen($user_id)
    {
        $currentUser = auth()->user();
        
        // Privacy check: User biasa tidak boleh stalking lokasi orang lain
        if (!in_array($currentUser->role, ['admin', 'officer', 'sar']) && $currentUser->id_user != $user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk melihat lokasi user lain.'
            ], 403);
        }

        $lastSeen = SignalPoint::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$lastSeen) {
            return response()->json([
                'success' => false,
                'message' => 'No location data found for this user.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $lastSeen
        ]);
    }

    /**
     * Get Nearby Hikers for Social Radar (Social Safety Phase 4)
     */
    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'nullable|numeric', // Radius in km
            'gunung_id' => 'required|exists:gunungs,id'
        ]);

        $lat = $request->latitude;
        $lon = $request->longitude;
        $radius = $request->radius ?? 2; // Default 2km
        $myId = auth()->user()->id_user; // 🛡️ FIX: pakai id_user (PK custom)

        // Haversine formula to calculate distance in SQL
        $signals = SignalPoint::select('signal_points.*')
            ->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$lat, $lon, $lat]
            )
            ->with(['user:id_user,name,avatar,hiking_level'])
            ->where('gunung_id', $request->gunung_id)
            ->where('user_id', '!=', $myId)
            ->where('created_at', '>=', now()->subMinutes(30))
            // 🛡️ FIX: GROUP BY user_id agar hanya tampilkan posisi terbaru per user
            // tanpa GROUP BY maka query tidak valid di strict SQL mode (ONLY_FULL_GROUP_BY)
            // Subquery approach: ambil MAX(id) per user, lalu filter berdasarkan distance
            ->whereIn('signal_points.id', function ($sub) use ($request) {
                $sub->selectRaw('MAX(id)')
                    ->from('signal_points')
                    ->where('gunung_id', $request->gunung_id)
                    ->groupBy('user_id');
            })
            // 🛡️ FIX: Gunakan orderByRaw untuk alias 'distance' agar portable di semua DB
            ->orderByRaw('distance')
            ->get()
            ->filter(fn ($s) => $s->distance <= $radius)
            ->values();

        // ✅ CHECK SOS STATUS for each hiker (Peer-to-Peer SOS Visibility)
        $activeSosUserIds = \App\Models\SosAlert::where('gunung_id', $request->gunung_id)
            ->whereIn('status', ['pending', 'acknowledged'])
            ->pluck('user_id')
            ->toArray();

        return response()->json([
            'success' => true,
            'message' => 'Nearby hikers loaded.',
            'count' => $signals->count(),
            'data' => $signals->map(function ($signal) use ($activeSosUserIds) {
                return [
                    'id' => $signal->id,
                    // Privacy-safe coordinates rounded to ~100m.
                    'latitude' => round($signal->latitude, 3),
                    'longitude' => round($signal->longitude, 3),
                    'signal_strength' => $signal->signal_strength,
                    'status' => $signal->status,
                    'is_sos' => in_array($signal->user_id, $activeSosUserIds), // 🔥 Peer-to-Peer SOS Visibility
                    'created_at' => $signal->created_at?->format('Y-m-d H:i:s'),
                    'user' => $signal->user ? [
                        'id_user' => $signal->user->id_user,
                        'name' => $signal->user->name,
                        'avatar' => $signal->user->avatar,
                        'hiking_level' => $signal->user->hiking_level,
                    ] : null,
                ];
            })->values()
        ]);
    }
}
