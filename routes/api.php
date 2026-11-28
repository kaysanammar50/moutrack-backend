<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiGunungController;
use App\Http\Controllers\ApiJalurController;
use App\Http\Controllers\ApiGuideController;
use App\Http\Controllers\ApiEdukasiController;
use App\Http\Controllers\ApiReviewController;
use App\Http\Controllers\ApiBeritaController;
use App\Http\Controllers\ApiLeaderboardController;
use App\Http\Controllers\ApiReportController;
use App\Http\Controllers\ApiKontakDaruratController;
use App\Http\Controllers\ApiProfileController;
use App\Http\Controllers\ApiEmergencyController;
use App\Http\Controllers\ApiSignalController;
use App\Http\Controllers\ApiWaterSourceController;
use App\Http\Controllers\ApiSOSController;
use App\Http\Controllers\ApiFavoriteController;
use App\Http\Controllers\ApiWeatherController;
use App\Http\Controllers\ApiPhotoHubController;
use App\Http\Controllers\ApiNotificationController;
use App\Http\Controllers\ApiManifestController;
use App\Http\Controllers\ApiTripPlannerController;
use App\Http\Controllers\ApiVolcanoController;
use App\Http\Controllers\ApiAuditLogController;

/*
|--------------------------------------------------------------------------
| API Routes untuk Moutrack
|--------------------------------------------------------------------------
| 
| Route ini diakses dengan prefix /api
| Contoh: http://localhost:8000/api/register
|
*/

// ============================================
// PUBLIC ROUTES (Tidak perlu login)
// ============================================

// Authentication
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login'])->middleware('throttle:login'); // 🛡️ Anti brute force
Route::post('/auth/google', [ApiAuthController::class, 'googleLogin']);

// Gunung - List & Detail
Route::get('/gunungs', [ApiGunungController::class, 'index']);
Route::get('/volcano/status', [ApiVolcanoController::class, 'index']);
Route::get('/gunung/{id}/volcano-status', [ApiVolcanoController::class, 'show']);
Route::get('/gunung/{id}/weather', [ApiWeatherController::class, 'show']); 
Route::get('/weather/by-location', [ApiWeatherController::class, 'byLocation']); // ← NEW: Universal Weather
Route::get('/berita', [ApiBeritaController::class, 'index']); // List semua gunung
Route::get('/gunung/search', [ApiGunungController::class, 'search']); // Search gunung
Route::get('/gunung/filter', [ApiGunungController::class, 'filter']); // Filter by kesulitan
Route::get('/gunung/{id}', [ApiGunungController::class, 'show']); // Detail gunung
Route::get('/gunung/{id}/realtime-condition', [ApiGunungController::class, 'realtimeCondition']); 
Route::get('/gunung/{gunung_id}/jalur', [ApiJalurController::class, 'byGunung']); // Jalur per gunung
Route::get('/jalur/{id}', [ApiJalurController::class, 'show']); // Detail jalur
Route::get('/jalur/{id}/map-data', [ApiGunungController::class, 'mapData']); // New: Dynamic Map Data (GeoJSON + Checkpoints)

// Guide
Route::get('/gunung/{gunung_id}/guide', [ApiGuideController::class, 'byGunung']); // Guide per gunung

// Kondisi & Aturan
Route::get('/gunung/{gunung_id}/kondisi', [ApiGunungController::class, 'kondisi']); 
Route::get('/gunung/{gunung_id}/aturan', [ApiGunungController::class, 'aturan']); 

// Edukasi
Route::get('/edukasi', [ApiEdukasiController::class, 'index']); 
Route::get('/gunung/{gunung_id}/edukasi', [ApiEdukasiController::class, 'byGunung']); 
Route::get('/edukasi/kategori/{kategori}', [ApiEdukasiController::class, 'byKategori']); 

// Photos (Galeri)
Route::get('/gunung/{gunung_id}/photos', [ApiGunungController::class, 'photos']); 
Route::get('/community/photo/{id}/comments', [ApiPhotoHubController::class, 'getComments']); 

// Gears (Persyaratan Alat)
Route::get('/gunung/{gunung_id}/gears', [ApiGunungController::class, 'gears']); 

// Reviews (Public)
Route::get('/gunung/{gunung_id}/reviews', [ApiReviewController::class, 'byGunung']);

// Leaderboard (Public — selaras dengan web portal)
Route::get('/leaderboard/elite', [ApiLeaderboardController::class, 'elite']);
Route::get('/leaderboard/mountains/favorited', [ApiLeaderboardController::class, 'mostFavorited']);
Route::get('/leaderboard/mountains/reviewed', [ApiLeaderboardController::class, 'mostReviewed']);
Route::get('/leaderboard/mountains/top-rated', [ApiLeaderboardController::class, 'topRated']); 

// Kontak Darurat (Public - for emergency access)
Route::get('/kontak-darurat', [ApiKontakDaruratController::class, 'index']);
Route::get('/gunung/{gunung_id}/kontak-darurat', [ApiKontakDaruratController::class, 'byGunung']);

// Emergency Guides (Public)
Route::get('/emergency-guides', [ApiEmergencyController::class, 'index']);


// Broadcasts & Notifications
Route::get('/broadcasts', [ApiNotificationController::class, 'index']);

// Trip Planner (NEW)
Route::get('/trip-planner/generate', [ApiTripPlannerController::class, 'generate']);

// ============================================
// PROTECTED ROUTES (Harus login dulu)
// ============================================

Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    // Route::get('/profile', [ApiAuthController::class, 'getProfile']); // Old endpoint
    Route::put('/profile', [ApiAuthController::class, 'updateProfile']);

    // Profile Features (New)
    Route::get('/profile/summary', [ApiProfileController::class, 'summary']);
    Route::match(['put', 'post'], '/profile/update', [ApiProfileController::class, 'update']); // ← Support POST for file upload
    Route::get('/profile/climbing-history', [ApiProfileController::class, 'history']);
    Route::get('/profile/my-reviews', [ApiReviewController::class, 'myReviews']); // ← TAMBAH INI
    Route::get('/profile/my-photos', [ApiProfileController::class, 'myPhotos']); // ← TAMBAH INI
    Route::get('/profile/achievements', [ApiProfileController::class, 'achievements']);
    Route::get('/notifications/coordination', [ApiNotificationController::class, 'coordination']);
    Route::post('/broadcasts/{id}/read', [ApiNotificationController::class, 'markAsRead']);

    // Reviews (Perlu login untuk create/helpful/edit/delete)
    Route::post('/reviews', [ApiReviewController::class, 'store']); 
    Route::put('/reviews/{id}', [ApiReviewController::class, 'update']); // ← TAMBAH INI
    Route::delete('/reviews/{id}', [ApiReviewController::class, 'destroy']); // ← TAMBAH INI
    Route::post('/reviews/{id}/helpful', [ApiReviewController::class, 'helpful']); 
    Route::delete('/reviews/{id}/helpful', [ApiReviewController::class, 'unhelpful']); 

    // Favorites
    // 🛡️ FIX: Hapus middleware ganda (sudah ada di parent group)
    Route::get('/favorit', [ApiFavoriteController::class, 'index']);
    Route::post('/favorit', [ApiFavoriteController::class, 'store']);
    Route::put('/favorit/{gunung_id}', [ApiFavoriteController::class, 'update']);
    Route::delete('/favorit/{gunung_id}', [ApiFavoriteController::class, 'destroy']);

    // Signal & Heatmap
    Route::get('/gunung/{gunung_id}/signals', [ApiSignalController::class, 'index']);
    Route::post('/signals', [ApiSignalController::class, 'store'])->middleware('throttle:signals');
    Route::get('/user/{user_id}/last-seen', [ApiSignalController::class, 'lastSeen']);

    // Community Water Sources
    Route::get('/gunung/{gunung_id}/water-sources', [ApiWaterSourceController::class, 'index']);
    Route::post('/water-sources', [ApiWaterSourceController::class, 'store']); // Report from mobile

    // ============================================
    // SOS EMERGENCY ALERTS
    // ============================================
    Route::post('/sos', [ApiSOSController::class, 'store'])->middleware('throttle:sos'); // 🛡️ Anti spam SOS
    Route::get('/sos/active', [ApiSOSController::class, 'active']);    // Cek SOS aktif
    Route::put('/sos/{id}/cancel', [ApiSOSController::class, 'cancel']); // Batalkan SOS
    Route::get('/sos/history', [ApiSOSController::class, 'history']);  // History SOS
    Route::post('/sos/token', [ApiSOSController::class, 'updateToken']); // NEW: Update FCM Token

    // Nearby Hikers (Social Radar)
    Route::get('/signals/nearby', [ApiSignalController::class, 'nearby']);

    // Reports (Jalur)
    Route::post('/reports', [ApiReportController::class, 'store']);

    // Hiker Manifest (Check-in/Check-out)
    Route::post('/manifests', [ApiManifestController::class, 'store']);
    Route::get('/manifests/active', [ApiManifestController::class, 'active']);
    Route::post('/manifests/checkout', [ApiManifestController::class, 'checkOut']);

    // ============================================
    // FIELD SAFETY AUDIT & LOGGING
    // ============================================
    Route::post('/audit/sync', [ApiAuditLogController::class, 'sync']);
    Route::get('/audit/logs', [ApiAuditLogController::class, 'index']); // For admin portal later

    // ============================================
    // COMMUNITY HUB (PHOTO SOCIAL)
    // ============================================
    Route::get('/community/feed', [ApiPhotoHubController::class, 'getFeed']);
    Route::post('/community/photos', [ApiPhotoHubController::class, 'store']); // NEW: Upload photo
    Route::post('/community/photo/{id}/like', [ApiPhotoHubController::class, 'toggleLike']);
    Route::post('/community/photo/{id}/comment', [ApiPhotoHubController::class, 'addComment']);
    Route::delete('/community/photo/{id}', [ApiPhotoHubController::class, 'destroy']); // NEW: Delete photo
});
