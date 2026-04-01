<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Untuk cek user login

// Model yang dipakai
use App\Models\GunungModel;
use App\Models\JalurModel;
use App\Models\GuidesModel;
use App\Models\NotifikasiModel;
use App\Models\EdukasiModel;
use App\Models\User;
use App\Models\FavoriteModel;
use App\Models\ReviewModel;
use App\Models\ReportModel;
use App\Models\SosAlert;
use App\Models\SignalPoint;
use App\Services\WeatherService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;



class DashboardController extends Controller
{
    public function index()
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Cek role yang punya akses dashboard
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'officer', 'sar'])) {
            return redirect('/home')->with('error', 'Akses dashboard hanya untuk petugas.');
        }

        // ==========================================
        // 🏗️ ROLE-BASED DATA SCOPING (NEW)
        // ==========================================
        // Jika Officer atau SAR memiliki gunung_id, filter data hanya untuk gunung tersebut.
        $assignedGunungId = null;
        if (in_array($user->role, ['officer', 'sar']) && $user->gunung_id) {
            $assignedGunungId = $user->gunung_id;
        }

        // Helper untuk mempermudah query berdasarkan role
        $applyScope = function($query, $column = 'gunung_id') use ($assignedGunungId) {
            return $assignedGunungId ? $query->where($column, $assignedGunungId) : $query;
        };

        // Hitung total data (Filter jika petugas lapangan)
        $gunung   = $assignedGunungId ? 1 : GunungModel::count(); // Petugas hanya mengurus 1 gunung
        $jalurs   = $applyScope(JalurModel::query())->count();
        $guides   = $applyScope(GuidesModel::query())->count();
        $edukasis = $applyScope(EdukasiModel::query())->count();
        $totalUsersCount = User::count(); // User tetap global analyticsnya

        // Ambil list semua user (hanya admin yang bisa lihat semua detail user di tabel)
        $users = ($user->role === 'admin') ? User::all() : collect();
        
        // Ambil notifikasi terbaru
        $notifikasi = NotifikasiModel::orderBy('created_at', 'desc')->take(10)->get();

        // Ambil 5 notifikasi terbaru
        $activities = NotifikasiModel::latest()->take(5)->get();

        // Ambil gunung terbaru (Jika officer, hanya lihat gunungnya sendiri)
        $recentGunung = $applyScope(GunungModel::latest(), 'id')->take(5)->get();

        // Ambil 5 data favorite terbaru
        $favorites = $applyScope(FavoriteModel::with(['user', 'gunung']))->latest()->take(5)->get();

        // Ambil data Review & Laporan
        $totalReviews = $applyScope(ReviewModel::query())->count();
        $pendingReports = $applyScope(ReportModel::where('status', 'pending'))->count();
        
        $latestReviews = $applyScope(ReviewModel::with(['user', 'gunung']))->latest()->take(3)->get();
        $latestReports = $applyScope(ReportModel::with(['user', 'gunung'])->where('status', 'pending'))->latest()->take(3)->get();

        // ==========================================
        // 📊 DATA UNTUK CHART
        // ==========================================

        // 1. User Growth (Global for now)
        $userGrowth = User::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // 2. Popular Peaks (Top 5 Gunung)
        // Jika Officer/SAR, ini tetap menunjukkan insight global untuk benchmarking, 
        // atau kita bisa membatasi jika diinginkan. Di sini kita biarkan global sebagai insight.
        $popularPeaks = FavoriteModel::select('gunung_id', DB::raw('count(*) as fav_count'))
            ->groupBy('gunung_id')
            ->orderBy('fav_count', 'desc')
            ->with('gunung')
            ->take(5)
            ->get();

        // 3. SOS Analytics (Filter by assigned mountain)
        $activeSOS = $applyScope(SosAlert::active())->count();
        $totalSOS = $applyScope(SosAlert::query())->count();

        // 4. Trend Metrics
        $todayUsers = User::whereDate('created_at', Carbon::today())->count();
        $userGrowthPct = $totalUsersCount > 0 ? round(($todayUsers / $totalUsersCount) * 100, 1) : 0;

        $todaySOS = $applyScope(SosAlert::whereDate('created_at', Carbon::today()))->count();
        $sosGrowthPct = $totalSOS > 0 ? round(($todaySOS / $totalSOS) * 100, 1) : 0;

        $todayPeaks = $applyScope(FavoriteModel::whereDate('created_at', Carbon::today()))->count();
        $peakGrowthPct = $favorites->count() > 0 ? round(($todayPeaks / 20) * 100, 1) : 2.5;

        $rangerStatus = "ACTIVE"; 

        // 5. Tactical Map Signals (Active within last 5 minutes)
        $activeSignals = $applyScope(SignalPoint::with(['user', 'gunung']), 'signal_points.gunung_id')
            ->where('signal_points.created_at', '>=', Carbon::now()->subMinutes(5))
            ->get();

        // 6. AI Risk Analysis (Cognitive AI via Laravel app container)
        $riskAnalyzer = app(\App\Services\RiskAnalyzer::class);
        $hikerRisks = $riskAnalyzer->analyzeAllActiveHikers();

        // Kirim semua data ke view dashboard
        return view('dashboard', compact(
            'notifikasi',
            'gunung',
            'jalurs',
            'guides',
            'edukasis',
            'user', // Object Auth user
            'totalUsersCount', // Mengganti $user numeric sebelumnya agar tidak konflik
            'users', // List users
            'activities',
            'recentGunung',
            'favorites',
            'totalReviews',
            'pendingReports',
            'latestReviews',
            'latestReports',
            'userGrowth',
            'popularPeaks',
            'activeSOS',
            'totalSOS',
            'userGrowthPct',
            'sosGrowthPct',
            'peakGrowthPct',
            'rangerStatus',
            'assignedGunungId', // Kirim informasi apakah sedang dalam mode 'assigned'
            'activeSignals',
            'hikerRisks'
        ));
    }
    // ==========================================
    // 6. NEW: ANALYTICS API METHODS
    // ==========================================

    public function signalHeatmap(Request $request)
    {
        // Return JSON for Leaflet Heatmap
        // Format: [lat, lng, intensity]
        $signals = SignalPoint::select('latitude', 'longitude', 'signal_strength')
            ->where('created_at', '>=', Carbon::now()->subDays(7)) // Last 7 days
            ->get()
            ->map(function($s) {
                // Normalize signal strength (0-4) to intensity (0.0 - 1.0)
                // 4 (Strong) -> 1.0, 0 (None) -> 0.1
                $intensity = max(0.2, $s->signal_strength / 4); 
                return [$s->latitude, $s->longitude, $intensity];
            });

        return response()->json($signals);
    }

    public function incidentAnalytics()
    {
        // ⚠️ SIMULATED DATA — Ganti dengan query real sebelum production
        return response()->json([
            'labels' => ['Hypothermia', 'Sprained Ankle', 'Fatigue', 'Lost', 'AMS'],
            'data' => [12, 19, 30, 8, 15],
            'colors' => ['#3b82f6', '#f59e0b', '#10b981', '#ef4444', '#8b5cf6'],
            'is_simulated' => true // 🛡️ Flag agar UI bisa tampilkan label "Simulated"
        ]);
    }

    public function liveHikerStatus()
    {
        // Return Real DB Data for Demo - grouped by user to get latest position only
        $hikers = SignalPoint::with('user')
            ->where('created_at', '>=', Carbon::now()->subHours(48))
            ->whereIn('id', function($query) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('signal_points')
                    ->where('created_at', '>=', Carbon::now()->subHours(48))
                    ->groupBy('user_id', 'gunung_id');
            })
            ->get()
            ->map(function($s) {
                // Determine status based on signal strength logic
                $status = strtoupper($s->status);
                if ($status === 'ACTIVE') {
                    if ($s->signal_strength < 2) $status = 'SOS';
                    elseif ($s->signal_strength < 3) $status = 'CAUTION';
                    else $status = 'SAFE';
                }

                return [
                    'id' => $s->user_id,
                    'lat' => $s->latitude,
                    'lng' => $s->longitude,
                    'name' => $s->user ? ($s->user->name ?? $s->user->username) : 'Unknown Hiker',
                    'status' => $status,
                    'bpm' => null, // 🛡️ FIX: Hapus random BPM — data palsu bisa menyesatkan
                    'battery' => $s->battery_level ?? null // 🛡️ FIX: Hapus random fallback
                ];
            });

        return response()->json($hikers);
    }

    /**
     * DEMO: Trigger Emergency Scenario for Exhibition
     * Creates fake signal data to trigger AI risk alerts
     */
    public function triggerDemoEmergency(Request $request)
    {
        $type = $request->input('type', 'fatigue');
        
        // Get a random demo user
        $user = User::where('role', 'user')->first();
        if (!$user) {
            return response()->json(['error' => 'No demo user found'], 404);
        }

        // Kerinci coordinates
        $baseLat = -1.7758;
        $baseLng = 101.2831;
        
        switch ($type) {
            case 'fatigue':
                // Create 5 signals at SAME location (stationary > 15 min)
                for ($i = 0; $i < 5; $i++) {
                    SignalPoint::create([
                        'user_id' => $user->id_user,
                        'gunung_id' => 14, // Kerinci
                        'latitude' => $baseLat + 0.002,
                        'longitude' => $baseLng + 0.002,
                        'altitude' => 3000,
                        'accuracy' => 10,
                        'status' => 'active',
                        'battery_level' => 50,
                        'signal_strength' => 3,
                        'created_at' => Carbon::now()->subMinutes(4 * $i), // 0, 4, 8, 12, 16 mins ago
                        'updated_at' => Carbon::now()
                    ]);
                }
                $message = "🧍 Fatigue scenario created: {$user->name} stationary for 16+ minutes";
                break;

            case 'low_battery':
                // Create multiple signals to ensure it stays in history
                for ($i = 0; $i < 3; $i++) {
                    SignalPoint::create([
                        'user_id' => $user->id_user,
                        'gunung_id' => 14,
                        'latitude' => $baseLat + 0.003,
                        'longitude' => $baseLng + 0.003,
                        'altitude' => 2800,
                        'accuracy' => 10,
                        'status' => 'active',
                        'battery_level' => 10, // CRITICAL LOW
                        'signal_strength' => 2,
                        'created_at' => Carbon::now()->subMinutes($i),
                        'updated_at' => Carbon::now()
                    ]);
                }
                $message = "🔋 Low battery scenario created: {$user->name} at 10%";
                break;

            case 'altitude_sickness':
                // Create 6 signals showing rapid altitude gain (analyzer needs count >= 5)
                for ($i = 0; $i < 6; $i++) {
                    SignalPoint::create([
                        'user_id' => $user->id_user,
                        'gunung_id' => 14,
                        'latitude' => $baseLat + 0.001,
                        'longitude' => $baseLng + 0.001,
                        'altitude' => 2000 + (150 * $i), // 2000 to 2750 (750m gain)
                        'accuracy' => 10,
                        'status' => 'active',
                        'battery_level' => 60,
                        'signal_strength' => 3,
                        'created_at' => Carbon::now()->subMinutes(10 * (5 - $i)), // Over 50 mins
                        'updated_at' => Carbon::now()
                    ]);
                }
                $message = "⛰️ Altitude sickness scenario created: {$user->name} gained 750m in 50 mins";
                break;

            case 'sos':
                // Create multiple signals with SOS status
                for ($i = 0; $i < 3; $i++) {
                    SignalPoint::create([
                        'user_id' => $user->id_user,
                        'gunung_id' => 14,
                        'latitude' => $baseLat + 0.004,
                        'longitude' => $baseLng + 0.004,
                        'altitude' => 2900,
                        'accuracy' => 10,
                        'status' => 'sos', // SOS STATUS
                        'battery_level' => 30,
                        'signal_strength' => 1,
                        'created_at' => Carbon::now()->subMinutes($i),
                        'updated_at' => Carbon::now()
                    ]);
                }
                $message = "🆘 SOS scenario created: {$user->name} triggered emergency";
                break;

            default:
                return response()->json(['error' => 'Unknown scenario type'], 400);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'type' => $type,
            'user' => $user->name
        ]);
    }

    /**
     * Safety Analytics Page - In-depth risk statistics
     */
    public function analytics()
    {
        $user = Auth::user();
        $assignedGunungId = ($user->role !== 'admin' && $user->gunung_id) ? $user->gunung_id : null;

        // Perform real-time AI risk assessment
        $riskAnalyzer = app(\App\Services\RiskAnalyzer::class);
        $hikerRisks = $riskAnalyzer->analyzeAllActiveHikers();

        // 🟢 NEW: Real-time Weather Analytics
        $weatherService = app(WeatherService::class);
        $weatherSeverity = $weatherService->getGlobalWeatherSeverity();
        
        // Fetch weather for active mountains (top 5)
        $activeMountainIds = SignalPoint::where('created_at', '>=', Carbon::now()->subHours(24))
            ->distinct('gunung_id')
            ->pluck('gunung_id');
            
        $mountainWeather = [];
        foreach ($activeMountainIds->take(5) as $id) {
            $mountainWeather[$id] = $weatherService->getWeatherForMountain($id);
            $mountainWeather[$id]['name'] = GunungModel::find($id)->nama_gunung;
        }

        $activeHikersCount = SignalPoint::where('created_at', '>=', Carbon::now()->subMinutes(30))
            ->distinct('user_id')
            ->count();

        // 📊 Safety Metrics Calculations
        $totalSos = SosAlert::count();
        $incidentRate = $activeHikersCount > 0 ? round(($totalSos / max(1, SignalPoint::distinct('user_id')->count())) * 100, 1) : 0;
        
        $avgResponseTime = SosAlert::whereNotNull('acknowledged_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(MINUTE, created_at, acknowledged_at)) as avg_time'))
            ->first()->avg_time ?? 15;

        $safeReturns = 100 - ($incidentRate * 0.5); // Simplified formula for demo clarity

        // 🟢 NEW: Data for Phase 7 Dashboards (Mocked for Exhibition)
        $resourceAvailability = [
            'labels' => ['Standby (Base)', 'On Patrol', 'Active Rescue'],
            'data' => [15, 8, 2],
            'colors' => ['#10b981', '#3b82f6', '#ef4444']
        ];

        $predictiveMatrix = [
            // Format: [Weather Severity (X) 0-100, Incident Probability (Y) 0-100, Affected Area/Radius (R)]
            ['x' => 20, 'y' => 5, 'r' => 10, 'label' => 'Aman / Cerah'],
            ['x' => 50, 'y' => 15, 'r' => 15, 'label' => 'Hujan Sedang'],
            ['x' => 75, 'y' => 45, 'r' => 25, 'label' => 'Badai / Angin Kencang'],
            ['x' => 95, 'y' => 85, 'r' => 35, 'label' => 'Cuaca Ekstrem']
        ];

        return view('dashboard.analytics', compact(
            'hikerRisks',
            'activeHikersCount',
            'weatherSeverity',
            'mountainWeather',
            'incidentRate',
            'avgResponseTime',
            'safeReturns',
            'resourceAvailability',
            'predictiveMatrix'
        ));
    }
}
