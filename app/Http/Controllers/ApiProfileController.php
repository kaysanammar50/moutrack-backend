<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClimbingHistoryModel;
use App\Models\UserAchievement;
use Illuminate\Support\Facades\Auth;

class ApiProfileController extends Controller
{
    /**
     * SUMMARY PROFILE
     * GET /api/profile/summary
     * 
     * Returns: User info, Level Badge, Stats (Climbs, Reviews, Helpful)
     */
    public function summary(Request $request)
    {
        $user = $request->user();
        $userId = $user->id_user;

        // --- AUTO-SYNC: Migrasikan 'completed' favorite ke History (Permanen) ---
        // Ini memastikan kalau user hapus dari "Saved", data di profil tetep ada selamanya.
        $completedFavs = \App\Models\FavoriteModel::where('id_user', $userId)
            ->where('status', 'completed')
            ->get();

        foreach ($completedFavs as $fav) {
            $exists = \App\Models\ClimbingHistoryModel::where('user_id', $userId)
                ->where('gunung_id', $fav->gunung_id)
                ->exists();
            
            if (!$exists) {
                \App\Models\ClimbingHistoryModel::create([
                    'user_id' => $userId,
                    'gunung_id' => $fav->gunung_id,
                    'tanggal_pendakian' => $fav->climb_date ?? now()->format('Y-m-d'),
                    'status' => 'success',
                    'catatan' => $fav->notes ?? 'Ditandai selesai dari favorit'
                ]);
            }
        }

        // 1. HITUNG TOTAL GUNUNG (BERDASARKAN TABEL HISTORY - PERMANEN)
        // Kita hitung dari climbing_history, bukan favorit. 
        // Jadi kalau dihapus dari "Saved", angka di profil TETAP ADA.
        $totalClimbs = \App\Models\ClimbingHistoryModel::where('user_id', $userId)
            ->where('status', 'success')
            ->count();

        // 2. HITUNG TOTAL ULASAN (BERDASARKAN TABEL REVIEWS)
        $totalReviews = \App\Models\ReviewModel::where('user_id', $userId)->count();

        // 3. HITUNG TOTAL HELPUL VOTES
        $helpfulVotes = \App\Models\ReviewModel::where('user_id', $userId)->sum('helpful_count');

        // 4. TENTUKAN LEVEL (SESUAIKAN DENGAN ENUM DATABASE)
        // Enum: 'Beginner','Intermediate','Advanced','Expert'
        $level = 'Beginner';
        if ($totalClimbs >= 10) {
            $level = 'Expert';
        } elseif ($totalClimbs >= 5) {
            $level = 'Advanced';
        } elseif ($totalClimbs >= 2) {
            $level = 'Intermediate';
        }

        // --- Community Ranking System ---
        // Kita hitung jumlah laporan valid dari user ini
        $validContributions = \App\Models\ReportModel::where('user_id', $userId)
            ->where('status', 'verified')
            ->count();

        // Hitung total kontributor aktif (user yang punya minimal 1 laporan verified)
        $rankData = \App\Models\ReportModel::where('status', 'verified')
            ->select('user_id')
            ->selectRaw('count(*) as total')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->get();

        $userRank = 0;
        $totalContributors = $rankData->count();
        
        foreach ($rankData as $index => $data) {
            if ($data->user_id == $userId) {
                $userRank = $index + 1; // 1-based index
                break;
            }
        }
        
        $rankName = "Cadet"; // Default rank
        if ($userRank > 0) {
            $percentile = ($userRank / $totalContributors) * 100;
            if ($percentile <= 10) $rankName = "Elite Scout";
            elseif ($percentile <= 30) $rankName = "Veteran";
            elseif ($percentile <= 60) $rankName = "Explorer";
            else $rankName = "Active Hiker";
        }

        // Update level user di database jika berubah
        if ($user->hiking_level != $level) {
            $user->hiking_level = $level;
            $user->save();
        }

        // 5. BUNGKUS KE ARRAY STATS UNTUK ANDROID
        $stats = [
            'mountains_climbed' => (int) $totalClimbs,
            'total_reviews' => (int) $totalReviews,
            'helpful_votes' => (int) $helpfulVotes,
            'level' => $level,
            'community_rank' => $userRank > 0 ? "#$userRank" : "Unranked",
            'rank_title' => $rankName,
            'verified_reports' => $validContributions
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'stats' => $stats
            ]
        ], 200);
    }

    /**
     * CLIMBING HISTORY
     * GET /api/profile/climbing-history
     * Limit 5 default
     */
    public function history(Request $request)
    {
        $user = $request->user();
        $limit = $request->input('limit', 5);

        $histories = ClimbingHistoryModel::with('gunung')
            ->where('user_id', $user->id_user)
            ->orderBy('tanggal_pendakian', 'desc')
            ->limit($limit)
            ->get();

        $data = $histories->map(function ($history) {
            return [
                'id' => $history->id,
                'gunung_nama' => $history->gunung ? $history->gunung->nama_gunung : 'Unknown Mountain',
                'gunung_foto' => $history->gunung ? $history->gunung->foto_url : null,
                'tanggal' => $history->tanggal_pendakian,
                'status' => $history->status,
                'catatan' => $history->catatan
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }

    /**
     * ACHIEVEMENTS
     * GET /api/profile/achievements
     */
    public function achievements(Request $request)
    {
        $user = $request->user();

        // Fetch achievements (earned first)
        $achievements = UserAchievement::where('user_id', $user->id_user)
            ->orderBy('earned', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $achievements
        ], 200);
    }

    /**
     * MY PHOTOS (CONTRIBUTIONS)
     * GET /api/profile/my-photos
     */
    public function myPhotos(Request $request)
    {
        $user = $request->user();
        
        $photos = \App\Models\PhotoModel::with('gunung')
            ->where('user_id', $user->id_user)
            ->latest()
            ->get();

        $data = $photos->map(function ($photo) {
            return [
                'id' => $photo->id_photo,
                'photo_url' => $photo->photo_url,
                'caption' => $photo->caption,
                'status' => $photo->status,
                'gunung_nama' => $photo->gunung ? $photo->gunung->nama_gunung : 'Unknown Mountain',
                'created_at' => $photo->created_at->format('Y-m-d H:i:s')
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    /**
     * UPDATE PROFILE
     * PUT /api/profile/update
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $rules = [
            'name' => 'nullable|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id_user . ',id_user',
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->id_user . ',id_user',
            'password' => 'nullable|string|min:8',
            'current_password' => 'required_with:password|string', // 🛡️ WAJIB kalau mau ganti password
            'gender' => 'nullable|in:L,P', 
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:50',
        ];

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // --- HANDLE PHOTO UPLOAD (Multipart/Form-Data) ---
        if ($request->hasFile('photo')) {
            $request->validate([
                'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048' // Max 2MB
            ]);

            $file = $request->file('photo');
            // 🛡️ Sanitize filename — hindari path traversal & karakter aneh
            $filename = time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            // Simpan ke storage/app/public/profile-photos
            $path = $file->storeAs('profile-photos', $filename, 'public');
            
            // Update path di database
            $user->profile_photo_path = $path;
            
            // Update URL avatar utama agar sinkron
            $user->avatar = asset('storage/' . $path);
        }
        // Fallback: jika kirim URL string (legacy)
        elseif ($request->has('avatar') && filter_var($request->avatar, FILTER_VALIDATE_URL)) {
             $user->avatar = $request->avatar;
        }

        // Update fields if provided
        if ($request->has('name')) $user->name = $request->name;
        if ($request->has('username')) $user->username = $request->username;
        if ($request->has('email')) $user->email = $request->email;
        if ($request->has('gender')) $user->gender = $request->gender;
        if ($request->has('phone_number')) $user->phone_number = $request->phone_number;
        if ($request->has('address')) $user->address = $request->address;
        if ($request->has('emergency_contact')) $user->emergency_contact = $request->emergency_contact;
        
        // 🛡️ UPDATE PASSWORD — WAJIB verifikasi password lama dulu
        if ($request->filled('password')) {
            // Cek password lama
            if (!$request->filled('current_password') || !\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password lama salah'
                ], 403);
            }
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => $user
        ], 200);
    }
}
