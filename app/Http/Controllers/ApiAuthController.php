<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Google\Client as GoogleClient;

class ApiAuthController extends Controller
{
    /**
     * GOOGLE LOGIN (JSON VERSION)
     * POST /api/auth/google
     * 
     * Menerima idToken dari Android, memverifikasi ke Google, 
     * dan memberikan token akses Mountrack.
     */
    public function googleLogin(Request $request)
    {
        $request->validate([
            'idToken' => 'required|string',
        ]);

        $idToken = $request->idToken;
        $clientId = config('services.google.client_id');

        $client = new GoogleClient(['client_id' => $clientId]);
        $payload = $client->verifyIdToken($idToken);

        if ($payload) {
            $googleId = $payload['sub'];
            $email = $payload['email'];
            $name = $payload['name'];
            $picture = $payload['picture'] ?? null;

            // Cari user berdasarkan email (karena login via Google)
            $user = User::where('email', $email)->first();

            if (!$user) {
                // Register user baru via Google
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'username' => 'g_' . explode('@', $email)[0] . rand(10, 99),
                    'password' => Hash::make(\Illuminate\Support\Str::random(16)), // Random password
                    'avatar' => $picture,
                    'active' => true,
                    'member_since' => Carbon::now(),
                    'hiking_level' => 'Beginner',
                    'google_id' => $googleId, 
                ]);
                
                $user->role = 'user';
                $user->save();
            } else {
                // Update google_id jika belum ada
                if (empty($user->google_id)) {
                    $user->google_id = $googleId;
                    $user->save();
                }
                
                // Update avatar jika pake Google (optional)
                if ($picture && (empty($user->avatar) || str_contains($user->avatar, 'ui-avatars.com'))) {
                    $user->avatar = $picture;
                    $user->save();
                }
            }

            // Generate token Sanctum
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login Google berhasil',
                'token' => $token,
                'data' => $user
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Token Google tidak valid'
            ], 401);
        }
    }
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
            'password' => 'required|string|min:8',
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
        $user = $request->user();

        // Load relasi (eager loading untuk performa)
        $user->load([
            'favorites.gunung',
            'reviews.gunung',
            'achievements'
        ]);

        // Hitung statistik user dari tabel real (bukan hardcoded)
        $totalClimbs = \App\Models\ClimbingHistoryModel::where('user_id', $user->id_user)
            ->where('status', 'success')
            ->count();

        $totalReviews = \App\Models\ReviewModel::where('user_id', $user->id_user)->count();
        $helpfulVotes = \App\Models\ReviewModel::where('user_id', $user->id_user)->sum('helpful_count');

        $recentActivities = \App\Models\ClimbingHistoryModel::where('user_id', $user->id_user)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($history) {
                return [
                    'type' => 'climbing',
                    'gunung_id' => $history->gunung_id,
                    'tanggal' => $history->tanggal_pendakian,
                    'status' => $history->status
                ];
            })->toArray();

        $stats = [
            'mountains_climbed' => $totalClimbs,
            'total_reviews' => $totalReviews,
            'helpful_votes' => $helpfulVotes
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'stats' => $stats,
                'achievements' => $user->achievements,
                'recent_activities' => $recentActivities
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

}