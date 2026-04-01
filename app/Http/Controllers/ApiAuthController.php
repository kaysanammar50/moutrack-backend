<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserAchievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ApiAuthController extends Controller
{
    /**
     * REGISTER (JSON VERSION)
     * POST /api/register
     * 
     * CARA PAKAI DI POSTMAN:
     * - Method: POST
     * - Headers: 
     *   Content-Type: application/json
     *   Accept: application/json
     * - Body: raw (JSON)
     * 
     * CONTOH JSON:
     * {
     *   "username": "pendaki123",
     *   "password": "password123",
     *   "name": "Budi Santoso",
     *   "email": "budi@gmail.com",
     *   "avatar": "https://example.com/avatar.jpg"  // optional
     * }
     * 
     * EXPECTED OUTPUT:
     * {
     *   "success": true,
     *   "message": "Registrasi berhasil",
     *   "token": "1|abcd1234...",
     *   "data": { user object }
     * }
     */
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string|unique:users,username|min:3',
            'password' => 'required|string|min:6',
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email',
            'avatar' => 'nullable|string|url', // Sekarang terima URL string
            'gender' => 'nullable|in:L,P', // L = Laki-laki, P = Perempuan
            'phone_number' => 'nullable|string|max:20',
        ]);

        // Handle avatar
        // Kalau avatar dikirim (URL), pakai itu
        // Kalau tidak, pakai default dari UI Avatars dengan tema Moutrack
        if ($request->has('avatar') && !empty($request->avatar)) {
            $avatarPath = $request->avatar;
        } else {
            // Generate avatar default dengan warna tema ekspedisi
            $avatarPath = 'https://ui-avatars.com/api/?' . http_build_query([
                'name' => $request->name,
                'background' => 'DC2626', // Merah ekspedisi (sesuai tema Moutrack)
                'color' => 'ffffff',      // Text putih
                'size' => 256,            // Ukuran 256x256
                'bold' => true,
                'rounded' => true
            ]);
        }

        // Buat user baru
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'name' => $request->name,
            'email' => $request->email,
            'avatar' => $avatarPath,
            'active' => true,
            'member_since' => Carbon::now(),
            'hiking_level' => 'Beginner',
            'gender' => $request->gender,
            'phone_number' => $request->phone_number,
        ]);

        // 🛡️ Set role secara eksplisit (bukan via mass assignment)
        $user->role = 'user';
        $user->save();

        // Buat default achievements untuk user baru
        $this->createDefaultAchievements($user->id_user);

        // Generate token untuk autentikasi
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'token' => $token,
            'data' => $user
        ], 201); // HTTP 201 = Created
    }

    /**
     * LOGIN (JSON VERSION)
     * POST /api/login
     * 
     * CARA PAKAI DI POSTMAN:
     * - Method: POST
     * - Headers: 
     *   Content-Type: application/json
     *   Accept: application/json
     * - Body: raw (JSON)
     * 
     * CONTOH JSON:
     * {
     *   "username": "pendaki123",
     *   "password": "password123"
     * }
     * 
     * EXPECTED OUTPUT:
     * {
     *   "success": true,
     *   "message": "Login berhasil",
     *   "token": "2|xyz9876...",
     *   "data": { user object }
     * }
     * 
     * POSSIBLE ERROR:
     * - 401: Username/password salah
     * - 422: Validation error (username/password kosong)
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cari user berdasarkan username
        $user = User::where('username', $request->username)->first();

        // Cek kredensial
        if (!$user || !Hash::check($request->password, $user->password)) {
            // Return JSON error dengan status 401 (Unauthorized)
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah'
            ], 401);
        }

        // Cek apakah akun aktif
        if (!$user->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda tidak aktif. Hubungi admin.'
            ], 403); // HTTP 403 = Forbidden
        }

        // Generate token baru
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'data' => $user
        ], 200); // HTTP 200 = OK
    }

    /**
     * LOGOUT
     * POST /api/logout
     * 
     * CARA PAKAI DI POSTMAN:
     * - Method: POST
     * - Headers: 
     *   Authorization: Bearer 1|abcd1234...
     *   Accept: application/json
     * - Body: (kosong, tidak perlu)
     * 
     * EXPECTED OUTPUT:
     * {
     *   "success": true,
     *   "message": "Logout berhasil"
     * }
     */
    public function logout(Request $request)
    {
        // Hapus token yang sedang dipakai
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ], 200);
    }

    /**
     * GET PROFILE
     * GET /api/profile
     * 
     * CARA PAKAI DI POSTMAN:
     * - Method: GET
     * - Headers: 
     *   Authorization: Bearer 1|abcd1234...
     *   Accept: application/json
     * - Body: (kosong, tidak perlu)
     * 
     * EXPECTED OUTPUT:
     * {
     *   "success": true,
     *   "data": {
     *     "user": { ... },
     *     "stats": { mountains_climbed, total_reviews, helpful_votes },
     *     "achievements": [ ... ],
     *     "recent_activities": []
     *   }
     * }
     */
    public function getProfile(Request $request)
    {
        // Ambil user yang sedang login
        $user = $request->user();

        // Load relasi (eager loading untuk performa)
        $user->load([
            'favorites.gunung',
            'reviews.gunung',
            'achievements'
        ]);

        // Hitung statistik user
        $stats = [
            'mountains_climbed' => 0, // Sementara 0 (tabel activities belum ada)
            'total_reviews' => $user->total_reviews,
            'helpful_votes' => $user->helpful_votes
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'stats' => $stats,
                'achievements' => $user->achievements,
                'recent_activities' => [] // Kosong dulu
            ]
        ], 200);
    }

    /**
     * UPDATE PROFILE (JSON VERSION)
     * PUT /api/profile
     * 
     * CARA PAKAI DI POSTMAN:
     * - Method: PUT
     * - Headers: 
     *   Authorization: Bearer 1|abcd1234...
     *   Content-Type: application/json
     *   Accept: application/json
     * - Body: raw (JSON)
     * 
     * CONTOH JSON:
     * {
     *   "name": "Budi Updated",
     *   "email": "budi_new@gmail.com",
     *   "avatar": "https://example.com/new_avatar.jpg",
     *   "hiking_level": "Intermediate"
     * }
     * 
     * EXPECTED OUTPUT:
     * {
     *   "success": true,
     *   "message": "Profil berhasil diperbarui",
     *   "data": { updated user object }
     * }
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        // Validasi input
        $request->validate([
            'name' => 'sometimes|string|min:3',
            'email' => 'sometimes|email|unique:users,email,' . $user->id_user . ',id_user',
            'avatar' => 'sometimes|string|url', // URL string
            'hiking_level' => 'sometimes|in:Beginner,Intermediate,Advanced,Expert'
        ]);

        // Update hanya field yang dikirim
        $user->update($request->only(['name', 'email', 'avatar', 'hiking_level']));

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => $user
        ], 200);
    }

    /**
     * PRIVATE FUNCTION
     * Buat default achievements untuk user baru
     * 
     * PENJELASAN:
     * - Dipanggil otomatis pas register
     * - Buat 6 achievement kosong (earned = false)
     * - Nanti bisa di-unlock kalau user mencapai target
     */
    private function createDefaultAchievements($userId)
    {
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

        // Insert semua achievements ke database
        foreach ($achievements as $achievement) {
            UserAchievement::create([
                'user_id' => $userId,
                ...$achievement
            ]);
        }
    }
}