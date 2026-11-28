<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    // protected $namespace = 'App\\Http\\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(300)->by(optional($request->user())->id ?: $request->ip());
        });

        // 🛡️ Rate limit khusus untuk login (anti brute force)
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // 🛡️ Rate limit khusus untuk SOS (extra safety)
        RateLimiter::for('sos', function (Request $request) {
            return Limit::perMinute(10)->by(optional($request->user())->id ?: $request->ip());
        });

        // 🛡️ Rate limit khusus untuk telemetry signals (real-time tracking)
        // Default Android kirim sekitar tiap 5 detik (12/min). Patrol bisa lebih sering.
        // Kita kasih headroom supaya stabil, tapi tetap menahan spam/misconfig.
        RateLimiter::for('signals', function (Request $request) {
            $userId = optional($request->user())->id_user ?? optional($request->user())->id;
            $key = $userId ? "u:{$userId}" : "ip:" . $request->ip();
            return Limit::perMinute(300)->by($key); // Meningkatkan dari 120 ke 300
        });
    }
}
