<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\GunungController;
use App\Http\Controllers\JalurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuidesController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\AturanController;
use App\Http\Controllers\KondisiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SosController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\KontakDaruratController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\EmergencyController;
use App\Http\Controllers\GearController;
use App\Http\Controllers\GunungGearController;
use App\Http\Controllers\WaterSourceController;
use App\Http\Controllers\SignalMonitoringController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ValidationHubController;
use App\Http\Controllers\UserPortalController;
use App\Http\Controllers\MapImportController;
use App\Http\Controllers\HikerManifestController;
use App\Http\Controllers\RekomendasiController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [UserPortalController::class, 'index'])->name('user-portal.index');
Route::get('/explore', [UserPortalController::class, 'exploreMountains'])->name('user-portal.mountains');
Route::get('/mountain/{id}', [UserPortalController::class, 'mountainDetail'])->name('user-portal.mountain-detail');
Route::get('/community', [UserPortalController::class, 'community'])->name('user-portal.community');
Route::get('/about', [UserPortalController::class, 'about'])->name('user-portal.about');
Route::get('/download', [UserPortalController::class, 'download'])->name('user-portal.download');
Route::get('/leaderboard', [UserPortalController::class, 'leaderboard'])->name('user-portal.leaderboard');

Route::get('/trip-planner', [UserPortalController::class, 'tripPlanner'])->name('user-portal.planner');
Route::post('/api/trip/generate', [UserPortalController::class, 'generateTripPlan'])
    ->middleware('throttle:30,1')
    ->name('api.trip.generate');

Route::get('/rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi.index');
Route::get('/rekomendasi/{slug}', [RekomendasiController::class, 'showArticle'])->name('rekomendasi.article');
Route::get('/gear-kategori/{slug}', [RekomendasiController::class, 'byCategory'])->name('rekomendasi.category');




Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); // 🛡️ FIX: POST bukan GET (anti CSRF)
// Register
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [LoginController::class, 'register'])->name('register');


// Admin dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Legacy web hiker routes → landing / download only
Route::get('/home', fn () => redirect()->route('user-portal.index'));
Route::get('/profile', fn () => redirect()->route('user-portal.download'));
//gunungs

    Route::middleware(['auth', 'isStaff'])->group(function () {
        // READ - tampilkan semua data
        Route::get('/gunung', [GunungController::class, 'index']);

        // CREATE - form tambah gunung
        Route::get('/gunung/create', [GunungController::class, 'create']);
        Route::post('/gunung/store', [GunungController::class, 'store']);

        // UPDATE
        Route::get('/gunung/edit/{id}', [GunungController::class, 'edit']); // buka form edit
        Route::post('/gunung/update/{id}', [GunungController::class, 'update']); // submit edit
    //show detail
        Route::get('/gunung/show/{id}', [GunungController::class, 'show']);

        // DELETE - hapus data
        Route::delete('/gunung/delete/{id}', [GunungController::class, 'destroy']);

        // 🛡️ QUICK ACTIONS (NEW)
        Route::post('/gunung/toggle-status/{id}', [GunungController::class, 'toggleStatus'])->name('gunung.toggleStatus');

    Route::get('/jalur/create', [JalurController::class, 'create']);
        Route::post('/jalur/store', [JalurController::class, 'store']);
    Route::get('/jalur', [JalurController::class, 'index']);
        // UPDATE
        Route::get('/jalur/edit/{id}', [JalurController::class, 'edit']); // buka form edit
        Route::post('/jalur/update/{id}', [JalurController::class, 'update']); // submit edit
    //show detail
        Route::get('/jalur/show/{id}', [JalurController::class, 'show']);

        // DELETE - hapus data
        Route::delete('/jalur/delete/{id}', [JalurController::class, 'destroy']);
        
        // Map & Checkpoint Management
        Route::get('/jalur/checkpoints/{id}', [MapImportController::class, 'manageCheckpoints']);
        Route::post('/jalur/checkpoints/{id}/store', [MapImportController::class, 'storeCheckpoint']);
        Route::post('/jalur/checkpoints/update/{id}', [MapImportController::class, 'updateCheckpoint']);
        Route::delete('/jalur/checkpoints/delete/{id}', [MapImportController::class, 'destroyCheckpoint']);


    //Guide

    Route::get('/guide/create', [GuidesController::class, 'create']);
        Route::post('/guide/store', [GuidesController::class, 'store']);
    Route::get('/guide', [GuidesController::class, 'index']);
        // UPDATE
        Route::get('/guide/edit/{id}', [GuidesController::class, 'edit']); // buka form edit
        Route::post('/guide/update/{id}', [GuidesController::class, 'update']); // submit edit
    //show detail
        Route::get('/guide/show/{id}', [GuidesController::class, 'show']);

        // DELETE - hapus data
        Route::delete('/guide/delete/{id}', [GuidesController::class, 'destroy']);


    //Edukasi
    Route::get('/edukasi/create', [EdukasiController::class, 'create']);
        Route::post('/edukasi/store', [EdukasiController::class, 'store']);
    Route::get('/edukasi', [EdukasiController::class, 'index']);
        // UPDATE
        Route::get('/edukasi/edit/{id}', [EdukasiController::class, 'edit']); // buka form edit
        Route::post('/edukasi/update/{id}', [EdukasiController::class, 'update']); // submit edit
    //show detail
        Route::get('/edukasi/show/{id}', [EdukasiController::class, 'show']);

        // DELETE - hapus data
        Route::delete('/edukasi/delete/{id}', [EdukasiController::class, 'destroy']);


    //Aturan
    Route::get('/aturan/create', [AturanController::class, 'create']);
        Route::post('/aturan/store', [AturanController::class, 'store']);
    Route::get('/aturan', [AturanController::class, 'index']);
        // UPDATE
        Route::get('/aturan/edit/{id}', [AturanController::class, 'edit']); // buka form edit
        Route::post('/aturan/update/{id}', [AturanController::class, 'update']); // submit edit
    //show detail
        Route::get('/aturan/show/{id}', [AturanController::class, 'show']);

        // DELETE - hapus data
        Route::delete('/aturan/delete/{id}', [AturanController::class, 'destroy']);

    Route::get('/kondisi/create', [KondisiController::class, 'create']);
        Route::post('/kondisi/store', [KondisiController::class, 'store']);
    Route::get('/kondisi', [KondisiController::class, 'index']);
        // UPDATE
        Route::get('/kondisi/edit/{id}', [KondisiController::class, 'edit']); // buka form edit
        Route::post('/kondisi/update/{id}', [KondisiController::class, 'update']); // submit edit
    //show detail
        Route::get('/kondisi/show/{id}', [KondisiController::class, 'show']);

        // DELETE - hapus data
        Route::delete('/kondisi/delete/{id}', [KondisiController::class, 'destroy']);

    // SOS Monitoring Routes (Command Center) - Accessible by Staff
    Route::get('/sos-center', [SosController::class, 'index'])->name('sos.index');
    Route::post('/sos-center/bulk-update', [SosController::class, 'bulkUpdate'])->name('sos.bulkUpdate');
    Route::put('/sos-center/{id}/update', [SosController::class, 'updateStatus'])->name('sos.updateStatus');
    Route::delete('/sos-center/{id}/delete', [SosController::class, 'destroy'])->name('sos.destroy');
    // 🛡️ FIX: /sos-debug DIHAPUS — membocorkan server logs ke browser

    // Photos Management
    Route::get('/photos', [PhotoController::class, 'index']);
    Route::get('/photos/create', [PhotoController::class, 'create']);
    Route::post('/photos/store', [PhotoController::class, 'store']);
    Route::delete('/photos/{id}', [PhotoController::class, 'destroy']);

    // Kontak Darurat
    Route::get('/kontak', [KontakDaruratController::class, 'index']);
    Route::get('/kontak/create', [KontakDaruratController::class, 'create']);
    Route::post('/kontak/store', [KontakDaruratController::class, 'store']);
    Route::get('/kontak/edit/{id}', [KontakDaruratController::class, 'edit']);
    Route::post('/kontak/update/{id}', [KontakDaruratController::class, 'update']);
    Route::delete('/kontak/delete/{id}', [KontakDaruratController::class, 'destroy']);

    // Broadcast Center
    Route::get('/broadcast', [BroadcastController::class, 'index']);
    Route::get('/broadcast/create', [BroadcastController::class, 'create']);
    Route::post('/broadcast/store', [BroadcastController::class, 'store']);
    Route::delete('/broadcast/{id}', [BroadcastController::class, 'destroy']);

    // Emergency Toolkit
    Route::get('/emergency-toolkit', [EmergencyController::class, 'index']);
    Route::get('/emergency-toolkit/create', [EmergencyController::class, 'create']);
    Route::post('/emergency-toolkit/store', [EmergencyController::class, 'store']);
    Route::get('/emergency-toolkit/edit/{id}', [EmergencyController::class, 'edit']);
    Route::post('/emergency-toolkit/update/{id}', [EmergencyController::class, 'update']);
    Route::delete('/emergency-toolkit/delete/{id}', [EmergencyController::class, 'destroy']);
    Route::post('/emergency-toolkit/import', [EmergencyController::class, 'import']);

    // Gear Management
    Route::get('/gear', [GearController::class, 'index']);
    Route::get('/gear/create', [GearController::class, 'create']);
    Route::post('/gear/store', [GearController::class, 'store']);
    Route::get('/gear/edit/{id}', [GearController::class, 'edit']);
    Route::post('/gear/update/{id}', [GearController::class, 'update']);
    Route::delete('/gear/delete/{id}', [GearController::class, 'destroy']);

    // Admin TikTok & Affiliate Gear Management
    Route::get('/admin/affiliate-gear', [\App\Http\Controllers\AdminGearController::class, 'index'])->name('admin-gear.index');
    Route::get('/admin/affiliate-gear/create', [\App\Http\Controllers\AdminGearController::class, 'create'])->name('admin-gear.create');
    Route::post('/admin/affiliate-gear/store', [\App\Http\Controllers\AdminGearController::class, 'store'])->name('admin-gear.store');
    Route::get('/admin/affiliate-gear/{id}/edit', [\App\Http\Controllers\AdminGearController::class, 'edit'])->name('admin-gear.edit');
    Route::put('/admin/affiliate-gear/{id}', [\App\Http\Controllers\AdminGearController::class, 'update'])->name('admin-gear.update');
    Route::delete('/admin/affiliate-gear/{id}', [\App\Http\Controllers\AdminGearController::class, 'destroy'])->name('admin-gear.destroy');

    // Admin SEO Articles Management
    Route::get('/admin/affiliate-article', [\App\Http\Controllers\AdminArticleController::class, 'index'])->name('admin-article.index');
    Route::get('/admin/affiliate-article/create', [\App\Http\Controllers\AdminArticleController::class, 'create'])->name('admin-article.create');
    Route::post('/admin/affiliate-article/store', [\App\Http\Controllers\AdminArticleController::class, 'store'])->name('admin-article.store');
    Route::get('/admin/affiliate-article/{id}/edit', [\App\Http\Controllers\AdminArticleController::class, 'edit'])->name('admin-article.edit');
    Route::put('/admin/affiliate-article/{id}', [\App\Http\Controllers\AdminArticleController::class, 'update'])->name('admin-article.update');
    Route::delete('/admin/affiliate-article/{id}', [\App\Http\Controllers\AdminArticleController::class, 'destroy'])->name('admin-article.destroy');




    // Gunung Gear Management
    Route::get('/gunung/{id}/gears', [GunungGearController::class, 'index']);
    Route::post('/gunung/{id}/gears', [GunungGearController::class, 'store']);
    Route::delete('/gunung/{gunung_id}/gears/{gear_id}', [GunungGearController::class, 'destroy']);

    // Trail Reports Verification
    // Tactical Intelligence Hub (New Unified System)
    Route::get('/validation-hub', [ValidationHubController::class, 'index'])->name('validation.index');
    Route::post('/validation-hub/{type}/{id}/verify', [ValidationHubController::class, 'verify'])->name('validation.verify');
    Route::delete('/validation-hub/{type}/{id}', [ValidationHubController::class, 'destroy'])->name('validation.destroy');

    // Hiker Manifest (Digital Registry)
    Route::get('/manifest', [HikerManifestController::class, 'index'])->name('manifest.index');
    Route::post('/manifest', [HikerManifestController::class, 'store'])->name('manifest.store');
    Route::post('/manifest/{id}/check-in', [HikerManifestController::class, 'checkIn'])->name('manifest.checkin');
    Route::post('/manifest/{id}/check-out', [HikerManifestController::class, 'checkOut'])->name('manifest.checkout');
    Route::post('/manifest/{id}/verify-gear', [HikerManifestController::class, 'verifyGear'])->name('manifest.verify_gear');
    Route::delete('/manifest/{id}', [HikerManifestController::class, 'destroy'])->name('manifest.destroy');

    // Legacy Redirects
    Route::get("/reports", function() { return redirect()->route('validation.index', ['tab' => 'trail']); });
    Route::get("/report", function() { return redirect()->route('validation.index', ['tab' => 'trail']); });
    Route::get("/water-sources", function() { return redirect()->route('validation.index', ['tab' => 'water']); });

    // Signal Monitoring
    Route::get("/monitoring/signal", [SignalMonitoringController::class, "index"])->name('monitoring.signal');
    Route::get("/monitoring/signal-data", [SignalMonitoringController::class, "getData"]);
    Route::get("/monitoring/sos-data", [SignalMonitoringController::class, "getSosData"]);
    Route::get("/monitoring/heartbeat", [SignalMonitoringController::class, "getUnifiedHeartbeat"])->name('monitoring.heartbeat');
    Route::get("/monitoring/signal/trajectory/{userId}", [SignalMonitoringController::class, "getTrajectory"]);
    Route::post("/monitoring/signal/reset", [SignalMonitoringController::class, "reset"])->name('monitoring.signal.reset');
    Route::post("/monitoring/duty-log", [SignalMonitoringController::class, "storeDutyLog"])->name('monitoring.duty-log.store');
    Route::get("/monitoring/duty-log-data", [SignalMonitoringController::class, "getDutyLogs"])->name('monitoring.duty-log.data');

    // Adventure Hub dinonaktifkan sementara — arahkan ke monitoring sinyal.
    Route::get("/monitoring/adventure-hub", function () {
        return redirect()->route('monitoring.signal');
    })->name('monitoring.adventure_hub');

    // Dashboard Analytics Routes
    Route::get('/dashboard/live-monitoring', function () {
        return redirect()->route('monitoring.signal');
    })->name('dashboard.live-monitoring');
    
    Route::get('/dashboard/analytics', [DashboardController::class, 'analytics'])->name('dashboard.analytics');
    Route::get('/dashboard/analytics/export', [DashboardController::class, 'exportAnalytics'])->name('dashboard.analytics.export');

    Route::get('/api/analytics/heatmap', [DashboardController::class, 'signalHeatmap'])->name('api.analytics.heatmap');
    Route::get('/api/analytics/incidents', [DashboardController::class, 'incidentAnalytics'])->name('api.analytics.incidents');
    Route::get('/api/analytics/live-hikers', [DashboardController::class, 'liveHikerStatus'])->name('api.analytics.live');
    Route::get('/api/analytics/global-sos', [DashboardController::class, 'globalSosCheck'])->name('api.analytics.global_sos');
    Route::get('/api/monitoring/risks', [SignalMonitoringController::class, 'getRiskData'])->name('api.monitoring.risks');
    Route::get('/api/monitoring/trails', [SignalMonitoringController::class, 'getTrails'])->name('api.monitoring.trails');
    // 🛡️ Demo endpoint — HANYA tersedia di environment local/testing
    if (app()->environment('local', 'testing')) {
        Route::post('/api/demo/trigger-emergency', [DashboardController::class, 'triggerDemoEmergency'])->name('api.demo.emergency');
    }

    });

Route::middleware(['auth', 'isAdmin'])->group(function () {
    // User Management Routes (Standardized Pattern)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/update-role/{id}', [UserController::class, 'updateRole'])->name('users.updateRole');
    Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // 🛡️ Demo endpoints — HANYA tersedia di environment local/testing
    if (app()->environment('local', 'testing')) {
        Route::post('/admin/demo/trigger-sos', [\App\Http\Controllers\DemoController::class, 'triggerSos'])->name('admin.demo.trigger-sos');
        Route::post('/admin/demo/reset', [\App\Http\Controllers\DemoController::class, 'resetDemo'])->name('admin.demo.reset');
    }
});

// Language Switcher (accessible while authenticated)
Route::middleware(['auth'])->get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');
