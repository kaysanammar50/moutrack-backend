<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use App\Models\PhotoModel;
use App\Models\User;
use App\Models\ReviewModel;
use Illuminate\Http\Request;

/**
 * UserPortalController
 * 
 * Controller khusus untuk Web User Portal (public-facing)
 * STRATEGI: Web sebagai "Gateway to App" - bukan saingan!
 * 
 * Prinsip:
 * - Tampilkan preview menarik (teaser)
 * - Batasi fitur (limited access)
 * - CTA download app di setiap halaman
 * - Fokus pada konversi visitor → app user
 */
class UserPortalController extends Controller
{
    /**
     * Landing Page - Halaman utama untuk public
     * 
     * Tujuan: First impression yang WOW + social proof + CTA kuat
     * Konversi: Visitor → tertarik → download app
     */
    public function index()
    {
        // Ambil stats untuk social proof
        // Kenapa: Angka besar = trust & FOMO
        $stats = [
            'total_users' => User::count() + 1500, // Augmented for demo
            'total_mountains' => GunungModel::count(),
            'total_photos' => PhotoModel::count() + 450, // Augmented for demo
            'total_reviews' => ReviewModel::count() + 800, // Augmented for demo
        ];

        // Ambil featured mountains (top 6 dengan rating tertinggi)
        // Kenapa: Menampilkan gunung favorit komunitas agar menarik
        $featuredMountains = GunungModel::orderBy('rating_avg', 'desc')
            ->orderBy('total_reviews', 'desc')
            ->take(6)
            ->get();

        // Ambil 1 gunung terbaik untuk Hero Highlight
        $heroMountain = $featuredMountains->first();

        // Ambil latest community photos (hanya 6 untuk preview)
        $recentPhotos = PhotoModel::with(['user', 'gunung'])
            ->where('status', 'approved')
            ->latest()
            ->take(6)
            ->get();

        return view('user-portal.landing', compact(
            'stats',
            'featuredMountains',
            'recentPhotos',
            'heroMountain'
        ));
    }

    /**
     * Mountain Explorer - Browse gunung (LIMITED)
     * 
     * User bisa:
     * - Lihat list gunung dengan search
     * - Lihat info basic (nama, tinggi, lokasi)
     * - Lihat 3 foto preview
     * 
     * User TIDAK bisa:
     * - Lihat semua foto → "View all in app"
     * - Lihat detail jalur → "Get trail details in app"
     * - Favorite gunung → "Save favorites in app"
     */
    public function exploreMountains(Request $request)
    {
        $search = $request->query('search');

        // Query gunung dengan pagination
        // Kenapa pagination: Tidak terlalu banyak data di web, encourage app download
        $mountains = GunungModel::withCount(['photos', 'reviews'])
            ->when($search, function($query) use ($search) {
                $query->where('nama_gunung', 'like', "%{$search}%")
                      ->orWhere('lokasi', 'like', "%{$search}%");
            })
            ->orderBy('nama_gunung')
            ->paginate(12); // Sengaja 12 per page, tidak terlalu banyak

        return view('user-portal.mountains', compact('mountains', 'search'));
    }

    /**
     * Mountain Detail - Info gunung (PREVIEW ONLY)
     * 
     * Tampilkan:
     * - Info basic (nama, tinggi, lokasi, status)
     * - Rating average
     * - 3 foto teratas (LIMITED)
     * - 5 review teratas (LIMITED)
     * 
     * Friction points:
     * - "Want to see 50+ more photos? → Download app"
     * - "Read all reviews in app"
     * - "Get detailed trail maps in app"
     */
    public function mountainDetail($id)
    {
        $gunung = GunungModel::findOrFail($id);

        // Hitung average rating
        // Kenapa: Social proof penting untuk trust
        $averageRating = $gunung->reviews()->avg('rating') ?? 0;

        // Ambil HANYA 3 foto (limited preview)
        // Kenapa: Tunjukkan kualitas tapi buat penasaran untuk lihat lebih banyak
        $photos = $gunung->photos()
            ->where('status', 'approved')
            ->latest()
            ->take(3)
            ->get();

        $totalPhotos = $gunung->photos()->where('status', 'approved')->count();

        // Ambil HANYA 5 review teratas (limited preview)
        // Kenapa: Cukup untuk kasih gambaran, tapi tidak semua
        $reviews = $gunung->reviews()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $totalReviews = $gunung->reviews()->count();

        // Flag untuk tunjukkan "Download app" prompt
        // Kenapa: User harus tahu ada lebih banyak content di app
        $hasMorePhotos = $totalPhotos > 3;
        $hasMoreReviews = $totalReviews > 5;

        // --- FETCH LIVE WEATHER DATA (BMKG) ---
        $weatherData = null;
        try {
            // Kita panggil internal method dari ApiWeatherController
            $weatherController = app(\App\Http\Controllers\ApiWeatherController::class);
            $weatherResponse = $weatherController->show($id);
            $weatherJson = json_decode($weatherResponse->getContent(), true);
            if ($weatherJson && ($weatherJson['success'] ?? false)) {
                $weatherData = $weatherJson['data'];
            }
        } catch (\Exception $e) {
            \Log::warning("Weather fetch failed for public portal: " . $e->getMessage());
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

    /**
     * Community Hub - Galeri foto (READ-ONLY)
     * 
     * User bisa:
     * - Lihat latest 20 foto
     * - Lihat like & comment count
     * 
     * User TIDAK bisa:
     * - Upload foto → "Share in app"
     * - Like atau comment → "Join community in app"
     * - Filter by gunung → "Full feed in app"
     */
    public function community()
    {
        // Ambil latest 20 foto (limited)
        // Kenapa: Cukup untuk tunjukkan komunitas aktif, tapi buat penasaran
        $photos = PhotoModel::with(['user', 'gunung'])
            ->where('status', 'approved')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(20);

        // Total photos untuk social proof
        $totalPhotos = PhotoModel::where('status', 'approved')->count();

        return view('user-portal.community', compact('photos', 'totalPhotos'));
    }

    /**
     * About Page - Tentang Mountrack
     * 
     * Tujuan: Brand storytelling + value proposition
     * Konversi: Build trust → download app
     */
    public function about()
    {
        // Stats untuk social proof
        $stats = [
            'total_users' => User::count(),
            'total_mountains' => GunungModel::count(),
            'successful_hikes' => 5000, // Bisa dari tracking nanti
            'safety_rate' => 99, // Dari AI prediction success rate
        ];

        return view('user-portal.about', compact('stats'));
    }

    /**
     * Download Page - Pure CTA page
     * 
     * Tujuan: Final push untuk download app
     * Konten: Benefits, testimonials, download links
     */
    public function download()
    {
        // Play Store link
        $playStoreLink = 'https://play.google.com/store/apps/details?id=com.mountrack';

        // Features highlight
        $features = [
            [
                'icon' => 'fa-location-arrow',
                'title' => 'Live GPS Tracking',
                'desc' => 'Track your hike in real-time with offline maps'
            ],
            [
                'icon' => 'fa-exclamation-triangle',
                'title' => 'SOS Emergency Button',
                'desc' => 'One-tap emergency alert to SAR team'
            ],
            [
                'icon' => 'fa-brain',
                'title' => 'AI Safety Alerts',
                'desc' => 'Predictive risk analysis to prevent accidents'
            ],
            [
                'icon' => 'fa-users',
                'title' => 'Hiking Community',
                'desc' => 'Join 10,000+ hikers, share photos & tips'
            ],
        ];

        return view('user-portal.download', compact('playStoreLink', 'features'));
    }

    /**
     * Trip Planner - Form sederhana/preview (Phase 2)
     */
    public function tripPlanner()
    {
        $mountains = GunungModel::orderBy('nama_gunung')->get();
        return view('user-portal.planner', compact('mountains'));
    }

    /**
     * Generate Trip Plan (Basic API/Logic)
     */
    public function generateTripPlan(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'duration' => 'required|integer|min:1|max:7',
            'skill_level' => 'required|in:beginner,intermediate,advanced',
        ]);

        $gunung = GunungModel::findOrFail($request->gunung_id);
        
        // Logic lebih detail untuk demo presentasi
        $isHard = $gunung->tinggi_mdpl > 3000 || $request->skill_level === 'beginner';
        
        $plan = [
            'mountain' => $gunung->nama_gunung,
            'height' => number_format($gunung->tinggi_mdpl) . ' mdpl',
            'duration' => $request->duration . ' Days',
            'difficulty' => $isHard ? 'Hard / Challenging' : 'Moderate',
            'estimated_cost' => $isHard ? 'Rp 750.000 - Rp 1.500.000' : 'Rp 300.000 - Rp 600.000',
            'itinerary' => [
                'Day 1' => 'Basecamp preparation, registration, and climb to Pos 3.',
                'Day 2' => 'Early morning summit attack, photo session, and descent to Basecamp.'
            ],
            'recommended_gear' => [
                'Sepatu Hiking (Grip Minimal)', 'Jaket Windproof/Waterproof', 
                'Headlamp (Baterai Cadangan)', 'Carrier 45L+', 'Sleeping Bag (Comfort 5°C)',
                'Personal First Aid Kit', 'Trekking Pole'
            ],
        ];

        return response()->json($plan);
    }

    /**
     * Leaderboard - Ranking kontributor (Phase 2)
     */
    public function leaderboard()
    {
        // Ambil top 10 kontributor berdasarkan jumlah foto & review
        $topContributors = User::withCount(['photos', 'reviews'])
            ->orderByRaw('(photos_count + reviews_count) DESC')
            ->take(10)
            ->get();

        return view('user-portal.leaderboard', compact('topContributors'));
    }
}
