<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Izinkan Admin, Officer, dan SAR
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'officer', 'sar'])) {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki hak akses (Staff Only).');
    }
}
