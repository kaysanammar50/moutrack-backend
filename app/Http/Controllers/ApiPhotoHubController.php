<?php

namespace App\Http\Controllers;

use App\Models\PhotoModel;
use App\Models\PhotoLike;
use App\Models\PhotoComment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class ApiPhotoHubController extends Controller
{
    /**
     * GLOBAL COMMUNITY FEED
     * GET /api/community/feed
     */
    public function getFeed(Request $request)
    {
        $photos = PhotoModel::with(['user', 'gunung', 'likes', 'comments'])
            ->withCount(['likes', 'comments'])
            ->where('status', 'approved') // 🛡️ FIX KRITIS: Hanya tampilkan foto yang sudah disetujui admin
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // --- PRE-CALCULATE RANKS FOR USERS IN FEED (Performance Optimization) ---
        // Get unique user IDs from current page
        $uids = $photos->pluck('user_id')->unique();
        
        // Logic to get ranks (reusing logic from ProfileController)
        $rankData = \App\Models\ReportModel::where('status', 'verified')
            ->select('user_id')
            ->selectRaw('count(*) as total')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->get();
        
        $totalContributors = $rankData->count();
        $userRankMap = [];
        
        foreach ($rankData as $index => $rd) {
            $userRankMap[$rd->user_id] = [
                'rank' => $index + 1,
                'title' => $this->calculateRankTitle($index + 1, $totalContributors)
            ];
        }

        // Map data to include is_liked if user is logged in
        $userId = $request->user() ? $request->user()->id_user : null;

        $photos->getCollection()->transform(function ($photo) use ($userId) {
            $photo->is_liked = $userId ? $photo->likes->contains('user_id', $userId) : false;
            
            // Map User fields to ensure compatibility with Android non-nullable fields
            if ($photo->user) {
                $photo->user->name = $photo->user->name ?? $photo->user->username;
                
                // EXPLICIT: Ensure avatar_url is always present for Android
                $photo->user->avatar_url = $photo->user->avatar_url;
                
                // ATTACH RANK INFO
                $rankInfo = $userRankMap[$photo->user_id] ?? ['rank' => 0, 'title' => 'Cadet'];
                $photo->user->community_rank = $rankInfo['rank'] > 0 ? "#" . $rankInfo['rank'] : "Unranked";
                $photo->user->rank_title = $rankInfo['title'];
            } else {
                // If user is deleted or missing, provide a ghost user to avoid Android crash
                $photo->user = (object)[
                    'id_user' => 0,
                    'name' => 'Anonymous Climber',
                    'avatar' => null,
                    'avatar_url' => 'https://ui-avatars.com/api/?name=Anonymous&background=10b981&color=fff'
                ];
            }

            $photo->likes_count = (int) $photo->likes_count;
            $photo->comments_count = (int) $photo->comments_count;

            // Clean up relationships for lighter response
            unset($photo->likes); 
            return $photo;
        });

        return response()->json([
            'success' => true,
            'data' => $photos
        ], 200);
    }

    /**
     * STORE NEW PHOTO
     * POST /api/community/photos
     */
    public function store(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id', // FIX: Table name is gunungs
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120', // Max 5MB
            'caption' => 'nullable|string|max:500'
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $file->getClientOriginalExtension(); // 🛡️ Sanitized filename
            
            // Store in storage/app/public/photos
            $path = $file->storeAs('photos', $filename, 'public');

            $photo = PhotoModel::create([
                'user_id' => $request->user()->id_user,
                'gunung_id' => $request->gunung_id,
                'photo_path' => $path, // photos/filename.jpg
                'caption' => $request->caption,
                'status' => 'pending', // 🛡️ FIX KRITIS: Foto baru harus menunggu persetujuan admin
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil dikirim! Menunggu persetujuan admin sebelum tampil di komunitas.',
                'pending' => true, // Flag untuk Android agar tampilkan notifikasi "pending review"
                'data' => $photo->load(['user', 'gunung'])
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengunggah foto'
        ], 400);
    }

    /**
     * TOGGLE LIKE
     * POST /api/community/photo/{id}/like
     */
    public function toggleLike(Request $request, $id)
    {
        $userId = $request->user()->id_user;
        
        $like = PhotoLike::where('photo_id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($like) {
            $like->delete();
            $status = 'unliked';
        } else {
            PhotoLike::create([
                'photo_id' => $id,
                'user_id' => $userId
            ]);
            $status = 'liked';
        }

        return response()->json([
            'success' => true,
            'message' => 'Laporan suka diperbarui',
            'status' => $status,
            'likes_count' => PhotoLike::where('photo_id', $id)->count()
        ], 200);
    }

    /**
     * ADD COMMENT
     * POST /api/community/photo/{id}/comment
     */
    public function addComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000'
        ]);

        $comment = PhotoComment::create([
            'photo_id' => $id,
            'user_id' => $request->user()->id_user,
            'comment' => $request->comment
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil ditambahkan',
            'data' => $comment->load('user')
        ], 201);
    }

    /**
     * GET COMMENTS
     * GET /api/community/photo/{id}/comments
     */
    public function getComments($id)
    {
        $comments = PhotoComment::with('user')
            ->where('photo_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $comments
        ], 200);
    }
    /**
     * DELETE PHOTO
     * DELETE /api/community/photo/{id}
     */
    public function destroy(Request $request, $id)
    {
        $photo = PhotoModel::findOrFail($id);
        
        // Ensure user owns the photo
        if ($photo->user_id !== $request->user()->id_user) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus foto ini.'
            ], 403);
        }

        // Delete from storage
        if ($photo->photo_path) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        // Delete from db
        $photo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil dihapus dari komunitas.'
        ], 200);
    }

    /**
     * Helper to calculate rank title
     */
    private function calculateRankTitle($rank, $total)
    {
        if ($total <= 0 || $rank <= 0) return "Cadet";
        
        $percentile = ($rank / $total) * 100;
        if ($percentile <= 10) return "Elite Scout";
        if ($percentile <= 30) return "Veteran";
        if ($percentile <= 60) return "Explorer";
        return "Active Hiker";
    }
}
