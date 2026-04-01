<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\UserAchievement;
use Carbon\Carbon;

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
        if ($user->isAdmin() || $user->role == 'officer' || $user->role == 'sar') {
            return redirect()->intended('/dashboard');
        } else {
            return redirect()->intended('/home');
        }
    }

    /**
     * Tampilkan form register
     * GET /register
     */
    public function showRegisterForm()
    {
        // Kalau sudah login, redirect
        if (Auth::check()) {
            return $this->redirectAfterLogin(Auth::user());
        }
        
        return view('Auth.register');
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
        // Validasi input
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            // 🛡️ FIX: 'role' DIHAPUS dari validasi — user tidak boleh pilih role sendiri!
            'password' => 'required|string|min:6|confirmed', // confirmedOptions = harus ada password_confirmation
        ], [
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah digunakan',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // PENJELASAN: Create user baru
        // Password otomatis di-hash pakai bcrypt
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'name' => $request->username, // Default name = username
            'email' => $request->email,
            'active' => true, // Langsung aktif
            'member_since' => Carbon::now(),
            'hiking_level' => 'Beginner' // Level default
        ]);

        // 🛡️ FIX: Set role secara eksplisit — HANYA admin yang bisa assign role elevated
        $user->role = 'user';
        $user->save();

        // PENJELASAN: Buat default achievements untuk user baru
        $this->createDefaultAchievements($user->id_user);

        // Auto login setelah register
        Auth::login($user);

        // Redirect ke home dengan pesan sukses
        return redirect('/home')->with('success', 'Registrasi berhasil! Selamat datang di Mountrack.');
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

    /**
     * PRIVATE FUNCTION:
     * Buat default achievements untuk user baru
     */
    private function createDefaultAchievements($userId)
    {
        // Import model di atas kalau belum
        // use App\Models\UserAchievement;
        
        $achievements = [
            [
                'achievement_type' => 'first_summit',
                'title' => 'First Summit',
                'description' => 'Completed your first mountain climb',
                'earned' => false
            ],
            [
                'achievement_type' => 'review_master',
                'title' => 'Review Master',
                'description' => 'Written 5+ detailed reviews',
                'earned' => false
            ],
            [
                'achievement_type' => 'explorer',
                'title' => 'Explorer',
                'description' => 'Added 10+ mountains to favorites',
                'earned' => false
            ],
            [
                'achievement_type' => 'expert_climber',
                'title' => 'Expert Climber',
                'description' => 'Climbed 10+ mountains',
                'earned' => false
            ],
            [
                'achievement_type' => 'community_helper',
                'title' => 'Community Helper',
                'description' => 'Received 100+ helpful votes',
                'earned' => false
            ],
            [
                'achievement_type' => 'peak_master',
                'title' => 'Peak Master',
                'description' => 'Climbed 20+ mountains',
                'earned' => false
            ]
        ];

        // PENJELASAN: Cek apakah tabel user_achievements ada
        // Kalau belum ada, skip aja (opsional)
        try {
            foreach ($achievements as $achievement) {
                UserAchievement::create([
                    'user_id' => $userId,
                    ...$achievement
                ]);
            }
        } catch (\Exception $e) {
            // Kalau error (misal tabel belum ada), abaikan
            Log::info('Achievement creation skipped: ' . $e->getMessage());
        }
    }
}