<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use App\Models\User;
use App\Services\LeaderboardScoring;
use Illuminate\Support\Facades\DB;

class ApiLeaderboardController extends Controller
{
    public function mostFavorited()
    {
        $data = GunungModel::select('gunungs.*', DB::raw('COUNT(favorites.gunung_id) as total_favorit'))
            ->leftJoin('favorites', 'gunungs.id', '=', 'favorites.gunung_id')
            ->groupBy('gunungs.id')
            ->orderByDesc('total_favorit')
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'leaderboard' => 'most_favorited',
            'data' => $data,
        ]);
    }

    public function mostReviewed()
    {
        $data = GunungModel::select('gunungs.*', DB::raw('COUNT(reviews.gunung_id) as total_reviews'))
            ->leftJoin('reviews', 'gunungs.id', '=', 'reviews.gunung_id')
            ->groupBy('gunungs.id')
            ->orderByDesc('total_reviews')
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'leaderboard' => 'most_reviewed',
            'data' => $data,
        ]);
    }

    public function topRated()
    {
        $data = GunungModel::where('total_reviews', '>', 0)
            ->orderByDesc('rating_avg')
            ->take(10)
            ->get(['id', 'nama_gunung', 'rating_avg', 'total_reviews', 'lokasi', 'tinggi_mdpl']);

        return response()->json([
            'success' => true,
            'leaderboard' => 'top_rated',
            'data' => $data,
        ]);
    }

    public function elite()
    {
        $users = User::withCount([
            'photos' => fn ($q) => $q->where('status', 'approved'),
            'reviews',
            'waterSources',
            'trailReports',
        ])
            ->havingRaw('(photos_count + reviews_count + water_sources_count + trail_reports_count) > 0')
            ->orderByRaw('(photos_count * ' . LeaderboardScoring::POINTS_PER_PHOTO . ' + reviews_count * ' . LeaderboardScoring::POINTS_PER_REVIEW . ' + water_sources_count * ' . LeaderboardScoring::POINTS_PER_WATER_SOURCE . ' + trail_reports_count * ' . LeaderboardScoring::POINTS_PER_TRAIL_REPORT . ') DESC')
            ->take(20)
            ->get();

        $data = $users->map(function ($user, $index) {
            return [
                'rank' => $index + 1,
                'id' => $user->id_user,
                'name' => $user->name,
                'username' => $user->username,
                'avatar' => $user->avatar_url,
                'hiking_level' => LeaderboardScoring::getLevelFor($user),
                'photos_count' => $user->photos_count,
                'reviews_count' => $user->reviews_count,
                'water_sources_count' => $user->water_sources_count,
                'trail_reports_count' => $user->trail_reports_count,
                'total_points' => LeaderboardScoring::pointsFor($user),
                'badges' => LeaderboardScoring::getBadgesFor($user),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'leaderboard' => 'elite_hikers',
            'scoring' => [
                'photo' => LeaderboardScoring::POINTS_PER_PHOTO,
                'review' => LeaderboardScoring::POINTS_PER_REVIEW,
                'water_source' => LeaderboardScoring::POINTS_PER_WATER_SOURCE,
                'trail_report' => LeaderboardScoring::POINTS_PER_TRAIL_REPORT,
            ],
            'data' => $data,
        ]);
    }
}
