<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use Illuminate\Support\Facades\DB;

class ApiLeaderboardController extends Controller
{
    /**
     * Gunung paling banyak difavoritkan
     */
    public function mostFavorited()
    {
        $data = GunungModel::select('gunungs.*', DB::raw('COUNT(favorites.gunung_id) as total_favorit'))
            ->leftJoin('favorites', 'gunungs.id', '=', 'favorites.gunung_id')
            ->groupBy('gunungs.id')
            ->orderByDesc('total_favorit')
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'leaderboard' => 'most_favorited',
            'data' => $data
        ]);
    }

    /**
     * Gunung dengan review terbanyak
     */
    public function mostReviewed()
    {
        $data = GunungModel::select('gunungs.*', DB::raw('COUNT(reviews.gunung_id) as total_reviews'))
            ->leftJoin('reviews', 'gunungs.id', '=', 'reviews.gunung_id')
            ->groupBy('gunungs.id')
            ->orderByDesc('total_reviews')
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'leaderboard' => 'most_reviewed',
            'data' => $data
        ]);
    }

    /**
     * Gunung dengan rating tertinggi (kalau udah ada field rating di reviews)
     */
    public function topRated()
    {
        $data = GunungModel::select('gunungs.*', DB::raw('AVG(reviews.rating) as avg_rating'))
            ->leftJoin('reviews', 'gunungs.id', '=', 'reviews.gunung_id')
            ->groupBy('gunungs.id')
            ->orderByDesc('avg_rating')
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'leaderboard' => 'top_rated',
            'data' => $data
        ]);
    }
    /**
     * Pendaki Elite (Gamifikasi)
     * Ranking berdasarkan total kontribusi (foto + review)
     */
    public function elite()
    {
        $data = \App\Models\User::withCount(['photos', 'reviews'])
            ->orderByRaw('(photos_count + reviews_count) DESC')
            ->take(20)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'avatar' => $user->avatar_url ?? $user->avatar,
                    'hiking_level' => $user->hiking_level ?? 'Beginner',
                    'total_points' => ($user->photos_count * 10) + ($user->reviews_count * 15), // Basic gamification scoring
                    'badges' => ['Elite Hiker'], // Mock for now
                ];
            });

        // Sort descending by points since we just mapped it
        $data = $data->sortByDesc('total_points')->values();

        return response()->json([
            'status' => 'success',
            'leaderboard' => 'elite_hikers',
            'data' => $data
        ]);
    }
}
