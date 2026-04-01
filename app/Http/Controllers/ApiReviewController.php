<?php

namespace App\Http\Controllers;

use App\Models\ReviewModel;
use App\Models\ReviewHelpfulModel;
use App\Models\GunungModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ApiReviewController extends Controller
{
    /**
     * REVIEW PER GUNUNG - Tampilkan semua review di satu gunung
     * GET /api/gunung/{gunung_id}/reviews
     * 
     * Optional query params:
     * ?sort=helpful_desc  → Urutkan by helpful terbanyak
     * ?sort=rating_desc   → Urutkan by rating tertinggi
     * ?sort=newest        → Urutkan by terbaru (default)
     */
    public function byGunung($gunung_id, Request $request)
    {
        $query = ReviewModel::where('gunung_id', $gunung_id)
            ->with(['user', 'jalur']);

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'helpful_desc':
                    $query->orderBy('helpful_count', 'desc');
                    break;
                case 'rating_desc':
                    $query->orderBy('rating', 'desc');
                    break;
                case 'rating_asc':
                    $query->orderBy('rating', 'asc');
                    break;
                case 'newest':
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc'); // Default terbaru
        }

        $reviews = $query->get();

        $data = $reviews->map(function ($review) use ($request) {
            return [
                'id' => $review->id,
                'user' => [
                    'id' => $review->user->id_user,
                    'username' => $review->user->username,
                    // 'achievement_level' => $review->user->achievement_level,
                    // 'achievement_points' => $review->user->achievement_points,
                ],
                'jalur' => $review->jalur ? [
                    'id' => $review->jalur->id,
                    'nama_jalur' => $review->jalur->nama_jalur,
                ] : null,
                'rating' => $review->rating,
                'judul' => $review->judul,
                'review' => $review->review,
                'foto' => $review->foto_url,
                'tanggal_pendakian' => $review->tanggal_pendakian 
                    ? $review->tanggal_pendakian->format('Y-m-d') 
                    : null,
                'helpful_count' => $review->helpful_count,
                // Cek apakah user sudah klik helpful (kalau login)
                'is_helpful' => $request->user() 
                    ? $review->isHelpfulBy($request->user()->id_user) 
                    : false,
                'created_at' => $review->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data review berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * TAMBAH REVIEW - User submit review/pengalaman pendakian
     * POST /api/reviews
     * Header: Authorization: Bearer {token}
     * 
     * Body (multipart/form-data):
     * - gunung_id: int (required)
     * - jalur_id: int (optional)
     * - rating: int 1-5 (required)
     * - judul: string (optional)
     * - review: text (required)
     * - foto: file (optional, max 2MB)
     * - tanggal_pendakian: date (optional, format: Y-m-d)
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'gunung_id' => 'required|exists:gunungs,id',
            'jalur_id' => 'nullable|exists:jalurs,id',
            'rating' => 'required|integer|min:1|max:5',
            'judul' => 'nullable|string|max:255',
            'review' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048', // Max 2MB
            'tanggal_pendakian' => 'nullable|date|before_or_equal:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // 🛡️ RESTRUKSI: Harus COMPLETE dulu di favorit
        $isCompleted = \App\Models\FavoriteModel::where('id_user', $request->user()->id_user)
            ->where('gunung_id', $request->gunung_id)
            ->where('status', 'completed')
            ->exists();

        if (!$isCompleted) {
            return response()->json([
                'success' => false,
                'message' => 'Selesaikan pendakianmu terlebih dahulu (Mark as Climbed) untuk memberikan ulasan.'
            ], 403);
        }

        // Upload foto (kalau ada)
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto_review', 'public');
        }

        // Simpan review
        $review = ReviewModel::create([
            'user_id' => $request->user()->id_user,
            'gunung_id' => $request->gunung_id,
            'jalur_id' => $request->jalur_id,
            'rating' => $request->rating,
            'judul' => $request->judul,
            'review' => $request->review,
            'foto' => $fotoPath,
            'tanggal_pendakian' => $request->tanggal_pendakian,
        ]);

        // Update rating average gunung
        $this->updateGunungRating($request->gunung_id);

        // 🛡️ FIX: total_reviews sekarang dihitung via computed attribute di User model
        // (getTotalReviewsAttribute), jadi tidak perlu lagi increment manual.

        return response()->json([
            'success' => true,
            'message' => 'Review berhasil ditambahkan',
            'data' => [
                'id' => $review->id,
                'gunung_id' => $review->gunung_id,
                'rating' => $review->rating,
                'judul' => $review->judul,
                'foto' => $review->foto_url,
                'created_at' => $review->created_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }

    /**
     * MY REVIEWS - Tampilkan semua review yang ditulis user saat ini
     * GET /api/profile/my-reviews
     */
    public function myReviews(Request $request)
    {
        $reviews = ReviewModel::where('user_id', $request->user()->id_user)
            ->with(['gunung', 'jalur'])
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $reviews->map(function ($review) {
            return [
                'id' => $review->id,
                'gunung' => [
                    'id' => $review->gunung->id,
                    'nama_gunung' => $review->gunung->nama_gunung,
                ],
                'rating' => $review->rating,
                'judul' => $review->judul,
                'review' => $review->review,
                'foto' => $review->foto_url,
                'helpful_count' => $review->helpful_count,
                'created_at' => $review->created_at->format('Y-m-d'),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }

    /**
     * UPDATE REVIEW - User edit review miliknya
     * PUT /api/reviews/{id}
     */
    public function update($id, Request $request)
    {
        $review = ReviewModel::where('id', $id)
            ->where('user_id', $request->user()->id_user)
            ->first();

        if (!$review) {
            return response()->json(['success' => false, 'message' => 'Review tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'rating' => 'sometimes|required|integer|min:1|max:5',
            'judul' => 'nullable|string|max:255',
            'review' => 'sometimes|required|string',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        if ($request->hasFile('foto')) {
            if ($review->foto) {
                Storage::disk('public')->delete($review->foto); // 🛡️ FIX: pakai disk 'public' bukan cloud()
            }
            $review->foto = $request->file('foto')->store('foto_review', 'public');
        }

        if ($request->has('rating')) $review->rating = $request->rating;
        if ($request->has('judul')) $review->judul = $request->judul;
        if ($request->has('review')) $review->review = $request->review;
        
        $review->save();

        $this->updateGunungRating($review->gunung_id);

        return response()->json([
            'success' => true,
            'message' => 'Review berhasil diupdate',
            'data' => $review
        ], 200);
    }

    /**
     * DELETE REVIEW - User hapus review miliknya
     * DELETE /api/reviews/{id}
     */
    public function destroy($id, Request $request)
    {
        $review = ReviewModel::where('id', $id)
            ->where('user_id', $request->user()->id_user)
            ->first();

        if (!$review) {
            return response()->json(['success' => false, 'message' => 'Review tidak ditemukan'], 404);
        }

        $gunung_id = $review->gunung_id;
        
        if ($review->foto) {
            Storage::disk('public')->delete($review->foto); // 🛡️ FIX: pakai disk 'public' bukan cloud()
        }
        
        $review->delete();

        $this->updateGunungRating($gunung_id);

        // 🛡️ FIX: total_reviews sekarang dihitung via computed attribute di User model
        // (getTotalReviewsAttribute), jadi tidak perlu lagi decrement manual.

        return response()->json([
            'success' => true,
            'message' => 'Review berhasil dihapus'
        ], 200);
    }

    /**
     * HELPFUL REVIEW - User klik "review ini berguna"
     * POST /api/reviews/{id}/helpful
     * Header: Authorization: Bearer {token}
     */
    public function helpful($id, Request $request)
    {
        $review = ReviewModel::find($id);

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Review tidak ditemukan'
            ], 404);
        }

        // 🛡️ FIX: Cegah user klik helpful di review sendiri (self-vote)
        if ($review->user_id === $request->user()->id_user) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa menandai review sendiri sebagai berguna'
            ], 403);
        }

        // Cek apakah user sudah klik helpful sebelumnya
        $exists = ReviewHelpfulModel::where('review_id', $id)
            ->where('user_id', $request->user()->id_user)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah menandai review ini sebagai berguna'
            ], 400);
        }

        // Tambah helpful
        ReviewHelpfulModel::create([
            'review_id' => $id,
            'user_id' => $request->user()->id_user,
        ]);

        // Update helpful count
        $review->increment('helpful_count');

        // ✨ UPDATE ACHIEVEMENT - (DISABLED)
        // $reviewOwner = $review->user;
        // $oldLevel = $reviewOwner->achievement_level;
        // $reviewOwner->achievement_points += 3;
        // $reviewOwner->save();
        // $levelChanged = $this->checkAndUpdateAchievement($reviewOwner);

        return response()->json([
            'success' => true,
            'message' => 'Review ditandai sebagai berguna',
            'data' => [
                'review_id' => $review->id,
                'helpful_count' => $review->helpful_count,
            ],
            // 'reward' => [
            //     'recipient' => $reviewOwner->username,
            //     'points_earned' => 3,
            //     'new_level' => $reviewOwner->achievement_level,
            //     'level_up' => $levelChanged,
            // ]
        ], 200);
    }

    /**
     * BATALKAN HELPFUL - User batalkan klik helpful
     * DELETE /api/reviews/{id}/helpful
     * Header: Authorization: Bearer {token}
     */
    public function unhelpful($id, Request $request)
    {
        $review = ReviewModel::find($id);

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Review tidak ditemukan'
            ], 404);
        }

        // Hapus helpful
        $deleted = ReviewHelpfulModel::where('review_id', $id)
            ->where('user_id', $request->user()->id_user)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum menandai review ini sebagai berguna'
            ], 400);
        }

        // 🛡️ FIX: Cegah helpful_count jadi negatif
        if ($review->helpful_count > 0) {
            $review->decrement('helpful_count');
        }

        // ✨ KURANGI ACHIEVEMENT - (DISABLED)
        // $reviewOwner = $review->user;
        // $oldLevel = $reviewOwner->achievement_level;
        // $reviewOwner->achievement_points = max(0, $reviewOwner->achievement_points - 3);
        // $reviewOwner->save();
        // $levelChanged = $this->checkAndUpdateAchievement($reviewOwner);

        return response()->json([
            'success' => true,
            'message' => 'Helpful dibatalkan',
            'data' => [
                'review_id' => $review->id,
                'helpful_count' => $review->helpful_count,
            ]
        ], 200);
    }

    /**
     * ✨ PRIVATE FUNCTION - Update rating average gunung
     * Dipanggil setiap ada review baru
     */
    private function updateGunungRating($gunung_id)
    {
        $reviews = ReviewModel::where('gunung_id', $gunung_id)->get();
        
        $totalReviews = $reviews->count();
        $avgRating = $reviews->avg('rating');

        GunungModel::where('id', $gunung_id)->update([
            'rating_avg' => round($avgRating, 2),
            'total_reviews' => $totalReviews,
        ]);
    }

    /**
     * ✨ PRIVATE FUNCTION - Check dan update achievement level
     * Return true jika naik level, false jika tidak
     */
    // private function checkAndUpdateAchievement($user)
    // {
    //     $points = $user->achievement_points;
    //     $currentLevel = $user->achievement_level;
    //     $newLevel = 'BEGINNER';
    //     if ($points >= 50) { $newLevel = 'LEGEND'; } 
    //     elseif ($points >= 30) { $newLevel = 'SUMMIT_MASTER'; } 
    //     elseif ($points >= 15) { $newLevel = 'ADVENTURER'; } 
    //     elseif ($points >= 5) { $newLevel = 'EXPLORER'; }
    //     if ($currentLevel !== $newLevel) {
    //         $user->achievement_level = $newLevel;
    //         $user->save();
    //         return true; 
    //     }
    //     return false; 
    // }
}