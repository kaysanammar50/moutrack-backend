<?php

namespace App\Http\Controllers;

use App\Models\FavoriteModel;
use App\Models\GunungModel;
use App\Models\ClimbingHistoryModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * ============================================
 * FAVORITE CONTROLLER (SIMPLE - NO ACHIEVEMENT)
 * ============================================
 * 
 * FITUR:
 * - List favorites (with filter: planning/completed)
 * - Add favorite (with status: planning/completed)
 * - Update status (planning → completed)
 * - Remove favorite
 */
class ApiFavoriteController extends Controller
{
    /**
     * LIST FAVORIT USER
     * GET /api/favorit
     * Header: Authorization: Bearer {token}
     * 
     * Query params (optional):
     * ?status=planning  → Hanya gunung yang planning
     * ?status=completed → Hanya gunung yang udah didaki
     * 
     * RESPONSE:
     * {
     *   "success": true,
     *   "message": "Data favorit berhasil diambil",
     *   "data": [...],
     *   "stats": {
     *     "total": 15,
     *     "planning": 8,
     *     "completed": 7
     *   }
     * }
     */
    public function index(Request $request)
    {
        $query = FavoriteModel::where('id_user', $request->user()->id_user)
            ->with('gunung');

        // Filter by status (optional)
        if ($request->has('status') && in_array($request->status, ['planning', 'completed'])) {
            $query->where('status', $request->status);
        }

        $favorites = $query->orderBy('created_at', 'desc')->get();

        // Format data
        $data = $favorites->map(function ($favorite) {
            // Prevent crash if mountain is deleted
            if (!$favorite->gunung) {
                return null;
            }

            return [
                'id' => $favorite->id_favorite,
                'gunung' => [
                    'id' => $favorite->gunung->id,
                    'nama_gunung' => $favorite->gunung->nama_gunung,
                    'tinggi_mdpl' => $favorite->gunung->tinggi_mdpl,
                    'lokasi' => $favorite->gunung->lokasi,
                    'foto' => $favorite->gunung->foto_url,
                    'rating_avg' => (float) $favorite->gunung->rating_avg,
                    'total_reviews' => $favorite->gunung->total_reviews,
                ],
                'status' => $favorite->status ?? 'planning',
                'climb_date' => $favorite->climb_date,
                'notes' => $favorite->notes,
                'created_at' => $favorite->created_at->format('Y-m-d H:i:s'),
            ];
        })->filter()->values(); // Remove nulls and reindex

        // Hitung stats
        $allFavorites = FavoriteModel::where('id_user', $request->user()->id_user)->get();
        $completedFavorites = $allFavorites->where('status', 'completed');
        
        // --- AUTO-SYNC KE CLIMBING HISTORY ---
        // (Jika ada yang completed di favorit tapi belum ada di history)
        foreach ($completedFavorites as $fav) {
            $exists = ClimbingHistoryModel::where('user_id', $fav->id_user)
                ->where('gunung_id', $fav->gunung_id)
                ->exists();
            
            if (!$exists) {
                ClimbingHistoryModel::create([
                    'user_id' => $fav->id_user,
                    'gunung_id' => $fav->gunung_id,
                    'tanggal_pendakian' => $fav->climb_date ?? now()->format('Y-m-d'),
                    'status' => 'success',
                    'catatan' => $fav->notes ?? "Ditandai selesai dari favorit",
                ]);
            }
        }

        $stats = [
            'total' => $allFavorites->count(),
            'planning' => $allFavorites->where('status', 'planning')->count(),
            'completed' => $completedFavorites->count(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Data favorit berhasil diambil',
            'data' => $data,
            'stats' => $stats
        ], 200);
    }

    /**
     * TAMBAH FAVORIT
     * POST /api/favorit
     * Header: Authorization: Bearer {token}
     * 
     * Body JSON:
     * {
     *   "gunung_id": 1,
     *   "status": "planning",        // optional, default: planning
     *   "climb_date": "2026-02-15",  // optional, kalau status = completed
     *   "notes": "First summit!"     // optional
     * }
     * 
     * RESPONSE:
     * {
     *   "success": true,
     *   "message": "Gunung berhasil ditambahkan ke favorit",
     *   "data": {...}
     * }
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'gunung_id' => 'required|exists:gunungs,id',
            'status' => 'nullable|in:planning,completed',
            'climb_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek apakah sudah difavoritkan sebelumnya
        $exists = FavoriteModel::where('id_user', $request->user()->id_user)
            ->where('gunung_id', $request->gunung_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Gunung sudah ada di favorit Anda'
            ], 400);
        }

        // Tambah favorit
        $favorite = FavoriteModel::create([
            'id_user' => $request->user()->id_user,
            'gunung_id' => $request->gunung_id,
            'status' => $request->status ?? 'planning',
            'climb_date' => $request->climb_date,
            'notes' => $request->notes,
        ]);

        // Ambil data gunung
        $gunung = GunungModel::find($request->gunung_id);

        return response()->json([
            'success' => true,
            'message' => 'Gunung berhasil ditambahkan ke favorit',
            'data' => [
                'id' => $favorite->id_favorite,
                'gunung' => [
                    'id' => $gunung->id,
                    'nama_gunung' => $gunung->nama_gunung,
                    'tinggi_mdpl' => $gunung->tinggi_mdpl,
                    'lokasi' => $gunung->lokasi,
                    'foto' => $gunung->foto_url,
                ],
                'status' => $favorite->status,
                'climb_date' => $favorite->climb_date,
                'notes' => $favorite->notes,
                'created_at' => $favorite->created_at->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * UPDATE STATUS FAVORIT
     * PUT /api/favorit/{gunung_id}
     * Header: Authorization: Bearer {token}
     * 
     * Body JSON:
     * {
     *   "status": "completed",
     *   "climb_date": "2026-02-15",  // optional
     *   "notes": "Amazing experience!"  // optional
     * }
     * 
     * USE CASE:
     * User ubah dari "planning" → "completed" setelah berhasil mendaki
     * 
     * RESPONSE:
     * {
     *   "success": true,
     *   "message": "Status berhasil diupdate",
     *   "data": {...}
     * }
     */
    public function update(Request $request, $gunung_id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:planning,completed',
            'climb_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cari favorit
        $favorite = FavoriteModel::where('id_user', $request->user()->id_user)
            ->where('gunung_id', $gunung_id)
            ->first();

        if (!$favorite) {
            return response()->json([
                'success' => false,
                'message' => 'Gunung tidak ada di favorit Anda'
            ], 404);
        }

        // Update status
        $favorite->update([
            'status' => $request->status,
            'climb_date' => $request->climb_date ?? now()->format('Y-m-d'),
            'notes' => $request->notes,
        ]);

        // SINKRONISASI KE HISTORY (Jika status = completed)
        if ($request->status == 'completed') {
            // Cek apakah sudah ada di history
            $historyExists = ClimbingHistoryModel::where('user_id', $request->user()->id_user)
                ->where('gunung_id', $gunung_id)
                ->exists();

            if (!$historyExists) {
                ClimbingHistoryModel::create([
                    'user_id' => $request->user()->id_user,
                    'gunung_id' => $gunung_id,
                    'tanggal_pendakian' => $request->climb_date ?? now()->format('Y-m-d'),
                    'status' => 'success',
                    'catatan' => $request->notes ?? "Ditandai selesai dari favorit",
                ]);
            }

            // ✨ TAMBAH LOGIKA: Update Achievement
            $achievementUpdated = $this->checkAchievements($request->user()->id_user);
        }

        // Load relasi gunung
        $favorite->load('gunung');

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diupdate',
            'achievement_updated' => $achievementUpdated ?? false, 
            'data' => [
                'id' => $favorite->id_favorite,
                'gunung' => $favorite->gunung ? [
                    'id' => $favorite->gunung->id,
                    'nama_gunung' => $favorite->gunung->nama_gunung,
                    'tinggi_mdpl' => $favorite->gunung->tinggi_mdpl,
                    'lokasi' => $favorite->gunung->lokasi,
                    'foto' => $favorite->gunung->foto_url,
                ] : null,
                'status' => $favorite->status,
                'climb_date' => $favorite->climb_date,
                'notes' => $favorite->notes,
                'updated_at' => $favorite->updated_at->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * ✨ LOGIKA ACHIEVEMENT (PENCAPAIAN)
     * Memberikan lencana otomatis berdasarkan statistik user
     */
    private function checkAchievements($userId)
    {
        $completedCount = FavoriteModel::where('id_user', $userId)->where('status', 'completed')->count();
        $isUpdated = false;
        
        // 1. First Summit
        if ($completedCount >= 1) {
            $affected = \App\Models\UserAchievement::where('user_id', $userId)
                ->where('achievement_type', 'first_summit')
                ->where('earned', false)
                ->update([
                    'earned' => true,
                    'earned_at' => now()
                ]);
            if ($affected > 0) $isUpdated = true;
        }

        // 2. Expert Climber (Misal: sudah 5 gunung)
        if ($completedCount >= 5) {
            $affected = \App\Models\UserAchievement::where('user_id', $userId)
                ->where('achievement_type', 'expert_climber')
                ->where('earned', false)
                ->update([
                    'earned' => true,
                    'earned_at' => now()
                ]);
            if ($affected > 0) $isUpdated = true;
        }
        
        return $isUpdated;
    }

    /**
     * HAPUS FAVORIT
     * DELETE /api/favorit/{gunung_id}
     * Header: Authorization: Bearer {token}
     * 
     * RESPONSE:
     * {
     *   "success": true,
     *   "message": "Gunung berhasil dihapus dari favorit"
     * }
     */
    public function destroy($gunung_id, Request $request)
    {
        // Cari favorit
        $favorite = FavoriteModel::where('id_user', $request->user()->id_user)
            ->where('gunung_id', $gunung_id)
            ->first();

        if (!$favorite) {
            return response()->json([
                'success' => false,
                'message' => 'Gunung tidak ada di favorit Anda'
            ], 404);
        }

        // Hapus favorit
        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gunung berhasil dihapus dari favorit'
        ], 200);
    }
}