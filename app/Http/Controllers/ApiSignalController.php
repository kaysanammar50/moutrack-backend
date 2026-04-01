<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SignalPoint;

class ApiSignalController extends Controller
{
    /**
     * Get Signal Heatmap for a specific mountain
     */
    public function index($gunung_id)
    {
        $signals = SignalPoint::where('gunung_id', $gunung_id)
            ->with(['user:id_user,name', 'jalur:id,nama_jalur'])
            ->get();

        return response()->json([
            'success' => true,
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
            'gunung_id' => 'required|exists:gunungs,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'signal_strength' => 'required|integer|min:0|max:5',
            'altitude' => 'nullable|numeric',
            'battery_level' => 'nullable|integer|min:0|max:100',
            'status' => 'nullable|string', // Added status for SOS detection
        ]);

        $signal = SignalPoint::create([
            'user_id' => auth()->user()->id_user, // FIX: Pakai id_user (bukan id)
            'gunung_id' => $request->gunung_id,
            'jalur_id' => $request->jalur_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'altitude' => $request->altitude,
            'battery_level' => $request->battery_level,
            'status' => $request->status ?? 'active', // FIX: Fallback to 'active' to avoid NOT NULL violation
            'provider' => $request->provider,
            'signal_strength' => $request->signal_strength,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Signal point recorded.',
            'data' => $signal
        ], 201);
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
            ->where('created_at', '>=', now()->subMinutes(30)) // Only active in last 30 mins
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->get();

        // 🛡️ PRIVACY FIX: Jangan kirim koordinat exact — bulatkan ke ~100m precision
        // Ini mencegah stalking persis di gunung
        $safeData = $signals->map(function ($signal) {
            return [
                'user' => $signal->user ? [
                    'name' => $signal->user->name,
                    'avatar' => $signal->user->avatar,
                    'hiking_level' => $signal->user->hiking_level,
                ] : null,
                'distance_km' => round($signal->distance, 2),
                // Koordinat dibulatkan ke ~100m (3 decimal places)
                'approximate_lat' => round($signal->latitude, 3),
                'approximate_lng' => round($signal->longitude, 3),
                'last_seen' => $signal->created_at->diffForHumans(),
            ];
        });

        return response()->json([
            'success' => true,
            'count' => $signals->count(),
            'data' => $safeData
        ]);
    }
}
