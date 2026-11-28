<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use App\Models\HikerManifest;
use App\Models\PhotoModel;
use App\Models\ReportModel;
use App\Models\ReviewModel;
use App\Models\User;
use App\Services\TripPlannerService;
use Illuminate\Http\Request;

/**
 * Web User Portal — gateway ke aplikasi Android (bukan produk pendaki penuh di web).
 */
class UserPortalController extends Controller
{
    public function index()
    {
        // 🚀 Cache stats 5 menit agar tidak query DB setiap pageload
        $stats = \Illuminate\Support\Facades\Cache::remember('portal_stats', 300, function () {
            return [
                'total_users'      => User::count(),
                'total_mountains'  => GunungModel::count(),
                'total_photos'     => PhotoModel::where('status', 'approved')->count(),
                'total_reviews'    => ReviewModel::count(),
                'successful_hikes' => HikerManifest::where('status', 'completed')->count(),
            ];
        });

        // 🚀 FIX N+1: withCount photos & reviews sekaligus
        $featuredMountains = GunungModel::with([
                'photos' => fn ($q) => $q->where('status', 'approved')->latest()->limit(1),
            ])
            ->withCount(['photos as photos_count' => fn ($q) => $q->where('status', 'approved')])
            ->orderByDesc('rating_avg')
            ->orderByDesc('total_reviews')
            ->take(6)
            ->get();

        // 🚀 Satu GROUP BY query — bukan N query di dalam loop
        $mountainIds = $featuredMountains->pluck('id');
        $activeHikersMap = HikerManifest::whereIn('gunung_id', $mountainIds)
            ->whereIn('status', ['hiking', 'overdue', 'booked'])
            ->selectRaw('gunung_id, SUM(group_size) as total')
            ->groupBy('gunung_id')
            ->pluck('total', 'gunung_id');

        foreach ($featuredMountains as $mountain) {
            $mountain->active_hikers_count = (int) ($activeHikersMap[$mountain->id] ?? 0);
        }

        // 🚀 NEW: Data untuk peta kepadatan pendaki
        $mountainDensity = GunungModel::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'nama_gunung', 'latitude', 'longitude', 'status'])
            ->map(fn($m) => [
                'name' => $m->nama_gunung,
                'lat' => (float)$m->latitude,
                'lng' => (float)$m->longitude,
                'count' => (int)($activeHikersMap[$m->id] ?? 0),
                'status' => $m->status
            ]);

        $heroMountain = $featuredMountains->first();

        $recentPhotos = PhotoModel::with(['user', 'gunung'])
            ->where('status', 'approved')
            ->latest()
            ->take(6)
            ->get();

        $liveFeed = ReportModel::with('gunung')
            ->where('status', 'verified')
            ->latest()
            ->take(4)
            ->get()
            ->map(fn ($r) => [
                'title'  => 'Laporan jalur terverifikasi',
                'body'   => \Illuminate\Support\Str::limit($r->laporan ?? '', 120),
                'gunung' => $r->gunung?->nama_gunung ?? 'Gunung',
                'time'   => $r->created_at?->diffForHumans() ?? '',
            ]);

        return view('user-portal.landing', compact(
            'stats',
            'featuredMountains',
            'recentPhotos',
            'heroMountain',
            'liveFeed',
            'mountainDensity'
        ));
    }

    public function exploreMountains(Request $request)
    {
        $search = $request->query('search');

        $mountains = GunungModel::withCount(['photos', 'reviews'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_gunung', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_gunung')
            ->paginate(12)
            ->withQueryString();

        return view('user-portal.mountains', compact('mountains', 'search'));
    }

    public function mountainDetail($id)
    {
        $gunung = GunungModel::findOrFail($id);

        $averageRating = round((float) ($gunung->rating_avg ?: $gunung->reviews()->avg('rating') ?: 0), 1);

        $photos = $gunung->photos()
            ->where('status', 'approved')
            ->latest()
            ->take(3)
            ->get();

        $totalPhotos = $gunung->photos()->where('status', 'approved')->count();

        $reviews = $gunung->reviews()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $totalReviews = $gunung->reviews()->count();
        $hasMorePhotos = $totalPhotos > 3;
        $hasMoreReviews = $totalReviews > 5;

        $weatherData = null;
        try {
            $weatherController = app(ApiWeatherController::class);
            $weatherResponse = $weatherController->show($id);
            $weatherJson = json_decode($weatherResponse->getContent(), true);
            if ($weatherJson && ($weatherJson['success'] ?? false)) {
                $weatherData = $weatherJson['data'];
            }
        } catch (\Exception $e) {
            \Log::warning('Weather fetch failed for public portal: ' . $e->getMessage());
        }

        return view('user-portal.mountain-detail', compact(
            'gunung',
            'averageRating',
            'photos',
            'totalPhotos',
            'reviews',
            'totalReviews',
            'hasMorePhotos',
            'hasMoreReviews',
            'weatherData'
        ));
    }

    public function community(Request $request)
    {
        $gunungId = $request->query('gunung_id');
        $mountains = GunungModel::orderBy('nama_gunung')->get(['id', 'nama_gunung']);

        $photos = PhotoModel::with(['user', 'gunung'])
            ->where('status', 'approved')
            ->when($gunungId, fn ($q) => $q->where('gunung_id', $gunungId))
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $totalPhotos = PhotoModel::where('status', 'approved')->count();

        return view('user-portal.community', compact('photos', 'totalPhotos', 'mountains', 'gunungId'));
    }

    public function leaderboard()
    {
        $users = User::withCount([
                'photos' => fn($q) => $q->where('status', 'approved'),
                'reviews',
                'waterSources',
                'trailReports'
            ])
            ->where('role', 'user')
            ->get()
            ->map(function ($user) {
                $user->total_points = \App\Services\LeaderboardScoring::pointsFor($user);
                $user->level = \App\Services\LeaderboardScoring::getLevelFor($user);
                $user->badges = \App\Services\LeaderboardScoring::getBadgesFor($user);
                return $user;
            })
            ->sortByDesc('total_points')
            ->values()
            ->take(20);

        return view('user-portal.leaderboard', compact('users'));
    }

    public function about()
    {
        $stats = [
            'total_users' => User::count(),
            'total_mountains' => GunungModel::count(),
            'successful_hikes' => HikerManifest::where('status', 'completed')->count(),
            'total_photos' => PhotoModel::where('status', 'approved')->count(),
        ];

        return view('user-portal.about', compact('stats'));
    }

    public function download()
    {
        $playStoreLink = config('app.play_store_url', 'https://play.google.com/store/apps/details?id=com.mountrack');

        $features = [
            [
                'icon' => 'fa-location-arrow',
                'title' => 'Pelacakan GPS Langsung',
                'desc' => 'Lacak perjalanan dengan peta offline dan pemantauan keluarga',
            ],
            [
                'icon' => 'fa-exclamation-triangle',
                'title' => 'Tombol SOS Darurat',
                'desc' => 'Satu ketukan untuk alert ke tim SAR dengan koordinat GPS',
            ],
            [
                'icon' => 'fa-brain',
                'title' => 'Peringatan Keselamatan AI',
                'desc' => 'Analisis risiko untuk membantu mencegah kecelakaan',
            ],
            [
                'icon' => 'fa-users',
                'title' => 'Komunitas Pendaki',
                'desc' => 'Bagikan foto, review, dan tips jalur di seluruh Indonesia',
            ],
        ];

        return view('user-portal.download', compact('playStoreLink', 'features'));
    }

    public function tripPlanner()
    {
        $mountains = GunungModel::orderBy('nama_gunung')->get(['id', 'nama_gunung', 'tinggi_mdpl', 'status']);
        return view('user-portal.planner', compact('mountains'));
    }

    public function generateTripPlan(Request $request, TripPlannerService $planner)
    {
        $validated = $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'duration' => 'required|integer|min:1|max:7',
            'skill_level' => 'required|in:beginner,intermediate,advanced',
            'origin_city' => 'required|string|max:100',
        ]);

        $gunung = GunungModel::with(['jalurs', 'gears', 'aturans', 'kondisis', 'guides'])
            ->findOrFail($validated['gunung_id']);

        if ($gunung->status !== 'buka') {
            return response()->json([
                'message' => 'Gunung ini sedang ditutup untuk pendakian. Pilih gunung lain atau cek kembali nanti.',
            ], 422);
        }

        try {
            $plan = $planner->generate(
                $gunung,
                (int) $validated['duration'],
                $validated['skill_level'],
                $validated['origin_city']
            );

            return response()->json($plan, 200, [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (\Throwable $e) {
            \Log::error('Trip planner error: ' . $e->getMessage(), ['gunung_id' => $gunung->id]);

            return response()->json([
                'message' => 'Gagal membuat rencana. Pastikan database berjalan dan coba lagi.',
            ], 500);
        }
    }
}
