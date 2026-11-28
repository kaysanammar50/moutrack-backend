<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

/**
 * ============================================
 * LOGIN CONTROLLER - WEB (Dashboard Admin)
 * ============================================
 * 
 * FUNGSI:
 * - Handle login untuk admin dashboard (web)
 * - Handle register untuk user baru (web)
 * - Logout
 * 
 * PERBEDAAN dengan API:
 * - Web menggunakan Session authentication
 * - API menggunakan Token (Sanctum) authentication
 */
class LoginController extends Controller
{
    /**
     * Tampilkan form login
     * GET /login
     */
    public function showLoginForm()
    {
        // Kalau user sudah login, redirect ke dashboard
        if (Auth::check()) {
            return $this->redirectAfterLogin(Auth::user());
        }
        
        return view('Auth.login');
    }

    /**
     * Proses login
     * POST /login
     * 
     * PENJELASAN:
     * - Validasi input username & password
     * - Cek ke database apakah cocok
     * - Cek apakah akun aktif
     * - Redirect sesuai role (admin/user)
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        // Ambil username & password dari form
        $credentials = $request->only('username', 'password');
        $remember = $request->has('remember'); // Checkbox "Ingat Saya"

        // Coba login dengan credentials
        if (Auth::attempt($credentials, $remember)) {
            /** @var User $user */
            $user = Auth::user();

            // PENJELASAN: Cek apakah akun aktif
            // Kalau tidak aktif, logout dan tampilkan error
            if (!$user || !$user->isActive()) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Akun Anda tidak aktif. Hubungi administrator.'
                ])->withInput($request->only('username'));
            }

            // Regenerate session untuk keamanan (prevent session fixation)
            $request->session()->regenerate();

            // Redirect berdasarkan role
            return $this->redirectAfterLogin($user);
        }

        // Login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.'
        ])->withInput($request->only('username'));
    }

    /**
     * PRIVATE FUNCTION:
     * Redirect user setelah login berdasarkan role
     */
    private function redirectAfterLogin(User $user)
    {
        if ($user->isAdmin() || $user->role == 'officer') {
            return redirect()->intended('/dashboard');
        }

        // Web hanya untuk staff — akun pendaki pakai aplikasi Android
        Auth::logout();
        return redirect()
            ->route('user-portal.download')
            ->with('info', 'Akun pendaki hanya untuk aplikasi Mountrack. Silakan unduh aplikasi untuk mendaftar dan mendaki.');
    }

    /**
     * Tampilkan form register
     * GET /register
     */
    public function showRegisterForm()
    {
        return redirect()
            ->route('user-portal.download')
            ->with('info', 'Daftar akun pendaki hanya melalui aplikasi Mountrack di Play Store.');
    }

    /**
     * Alias untuk showRegisterForm (backward compatibility)
     */
    public function showRegistrationForm()
    {
        return $this->showRegisterForm();
    }

    /**
     * Proses register user baru
     * POST /register
     * 
     * PENJELASAN:
     * - Validasi input (username, password, email)
     * - Buat user baru dengan role 'user'
     * - Set member_since = hari ini
     * - Auto login setelah register
     */
    public function register(Request $request)
    {
        return redirect()
            ->route('user-portal.download')
            ->with('info', 'Daftar akun pendaki hanya melalui aplikasi Mountrack di Play Store.');
    }

    /**
     * Logout user
     * POST /logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah logout.');
    }
}