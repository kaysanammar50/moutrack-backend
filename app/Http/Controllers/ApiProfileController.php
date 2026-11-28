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
            $climbDate = $fav->climb_date ?? now()->format('Y-m-d');
            $exists = \App\Models\ClimbingHistoryModel::where('user_id', $userId)
                ->where('gunung_id', $fav->gunung_id)
                ->where('tanggal_pendakian', $climbDate)
                ->exists();
            
            if (!$exists) {
                \App\Models\ClimbingHistoryModel::create([
                    'user_id' => $userId,
                    'gunung_id' => $fav->gunung_id,
                    'tanggal_pendakian' => $climbDate,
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
            'total_points' => (int) \App\Services\LeaderboardScoring::pointsFor($user),
            'level' => $level,
            'verified_reports' => $validContributions
        ];

        // 6. AMBIL ACHIEVEMENTS
        $achievements = \App\Models\UserAchievement::where('user_id', $userId)
            ->orderBy('earned_at', 'desc')
            ->get();

        // 7. AMBIL HISTORY (Dikelompokkan berdasarkan Tahun)
        $historiesRaw = \App\Models\ClimbingHistoryModel::with(['gunung', 'gunung.jalurs'])
            ->where('user_id', $userId)
            ->orderBy('tanggal_pendakian', 'desc')
            ->get();

        $historyGrouped = [];
        foreach ($historiesRaw as $h) {
            $year = date('Y', strtotime($h->tanggal_pendakian));
            if (!isset($historyGrouped[$year])) {
                $historyGrouped[$year] = [];
            }

            // Cari jalur utama gunung untuk menampilkan "via Jalur X"
            $jalurNama = null;
            if ($h->gunung && $h->gunung->jalurs && $h->gunung->jalurs->isNotEmpty()) {
                $jalurNama = $h->gunung->jalurs->first()->nama_jalur;
            }

            // Gunakan catatan user jika ada kata 'via', atau fallback ke nama jalur DB
            $viaText = null;
            if (!empty($h->catatan) && stripos($h->catatan, 'via') !== false) {
                $viaText = $h->catatan;
            } elseif ($jalurNama) {
                $viaText = 'via ' . $jalurNama;
            }

            $historyGrouped[$year][] = [
                'id' => $h->id,
                'gunung_id' => $h->gunung_id,
                'gunung_nama' => $h->gunung ? $h->gunung->nama_gunung : 'Unknown',
                'gunung_foto' => $h->gunung ? $h->gunung->foto_url : null,
                'tinggi_mdpl' => $h->gunung ? (int)$h->gunung->tinggi_mdpl : null,
                'max_altitude' => $h->gunung ? (int)$h->gunung->tinggi_mdpl : null,
                'jalur_nama' => $jalurNama,
                'via_text' => $viaText,
                'lokasi' => $h->gunung ? $h->gunung->lokasi : null,
                'tanggal' => $h->tanggal_pendakian,
                'status' => $h->status,
                'catatan' => $viaText ?? $h->catatan,
            ];
        }

        // 8. AMBIL FAVORIT
        $favorites = \App\Models\FavoriteModel::with('gunung')
            ->where('id_user', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($fav) {
                return [
                    'id' => $fav->id_favorite,
                    'gunung_id' => $fav->gunung_id,
                    'gunung_nama' => $fav->gunung ? $fav->gunung->nama_gunung : 'Unknown',
                    'gunung_foto' => $fav->gunung ? $fav->gunung->foto_url : null,
                    'tinggi_mdpl' => $fav->gunung ? $fav->gunung->tinggi_mdpl : null,
                ];
            });

        // 9. AMBIL FOTO GALERI PENDAKIAN
        $photos = \App\Models\PhotoModel::where('user_id', $userId)
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($photo) {
                return [
                    'id' => $photo->id_photo,
                    'photo_url' => $photo->photo_url,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'stats' => $stats,
                'achievements' => $achievements,
                'history_grouped' => $historyGrouped,
                'favorites' => $favorites,
                'gallery' => $photos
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
            'blood_type' => 'nullable|string|max:5',
            'allergies' => 'nullable|string|max:500',
            'medical_history' => 'nullable|string|max:1000',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
        ];

        // ✅ BUG-16 FIX: Gabungkan semua rules ke satu validation call
        // Sebelumnya ada double validation (Validator::make + $request->validate() untuk foto),
        // menyebabkan 2x validation run dan error messages inconsistent
        if ($request->hasFile('photo')) {
            $rules['photo'] = 'image|mimes:jpeg,png,jpg,gif|max:2048';
        }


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
        if ($request->has('blood_type')) $user->blood_type = $request->blood_type;
        if ($request->has('allergies')) $user->allergies = $request->allergies;
        if ($request->has('medical_history')) $user->medical_history = $request->medical_history;
        if ($request->has('emergency_contact_name')) $user->emergency_contact_name = $request->emergency_contact_name;
        if ($request->has('emergency_contact_phone')) $user->emergency_contact_phone = $request->emergency_contact_phone;
        if ($request->has('weight')) $user->weight = $request->weight;
        if ($request->has('height')) $user->height = $request->height;
        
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

    /**
     * MY ACHIEVEMENTS
     * GET /api/profile/achievements
     */
    public function achievements(Request $request)
    {
        $user = $request->user();
        
        $achievements = UserAchievement::where('user_id', $user->id_user)
            ->orderBy('earned_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $achievements
        ]);
    }
}
