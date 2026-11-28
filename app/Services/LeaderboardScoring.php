<?php

namespace App\Services;

use App\Models\User;

/**
 * Skor leaderboard seragam (web + API mobile).
 * Foto = 10 poin, Review = 15 poin, Water Source = 20 poin, Trail Report = 25 poin.
 */
class LeaderboardScoring
{
    public const POINTS_PER_PHOTO = 10;
    public const POINTS_PER_REVIEW = 15;
    public const POINTS_PER_WATER_SOURCE = 20;
    public const POINTS_PER_TRAIL_REPORT = 25;

    public static function pointsFor(User $user): int
    {
        $photos = (int) ($user->photos_count ?? $user->photos()->count());
        $reviews = (int) ($user->reviews_count ?? $user->reviews()->count());
        $waterSources = (int) ($user->water_sources_count ?? $user->waterSources()->count());
        $trailReports = (int) ($user->trail_reports_count ?? $user->trailReports()->count());

        return ($photos * self::POINTS_PER_PHOTO) +
               ($reviews * self::POINTS_PER_REVIEW) +
               ($waterSources * self::POINTS_PER_WATER_SOURCE) +
               ($trailReports * self::POINTS_PER_TRAIL_REPORT);
    }

    public static function attachScores(iterable $users): void
    {
        foreach ($users as $user) {
            $user->total_points = self::pointsFor($user);
        }
    }

    /**
     * Get badges based on total points
     * UX: Progressive achievement system to encourage continued engagement
     */
    public static function getBadgesFor(User $user): array
    {
        $points = self::pointsFor($user);
        $badges = [];

        // Progressive badge system
        if ($points >= 100) $badges[] = 'Bronze';
        if ($points >= 300) $badges[] = 'Silver';
        if ($points >= 500) $badges[] = 'Gold';
        if ($points >= 1000) $badges[] = 'Diamond';
        if ($points >= 2000) $badges[] = 'Platinum';
        if ($points >= 5000) $badges[] = 'Legendary';

        return $badges;
    }

    /**
     * Get hiking level based on points
     * UX: Clear progression path for users
     */
    public static function getLevelFor(User $user): string
    {
        $points = self::pointsFor($user);

        return match (true) {
            $points >= 5000 => 'Legendary',
            $points >= 2000 => 'Elite',
            $points >= 1000 => 'Expert',
            $points >= 500 => 'Advanced',
            $points >= 300 => 'Intermediate',
            $points >= 100 => 'Beginner',
            default => 'Novice',
        };
    }
}
