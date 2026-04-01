<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ReviewModel;
use App\Models\PhotoModel;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class LeaderboardEliteSeeder extends Seeder
{
    public function run()
    {
        // Cleanup existing operator if exists
        User::where('username', 'mountrack_operator')->delete();

        // Add Operator User
        $operator = User::create([
            'username' => 'mountrack_operator',
            'name' => 'Mountrack Operator',
            'email' => 'operator@mountrack.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'active' => 1,
            'member_since' => Carbon::now()->subYears(2),
            'hiking_level' => 'Expert',
            'gender' => 'P', // Change operator to P (Female) to showcase Hijab Hiker
            'avatar' => 'https://images.unsplash.com/photo-1589156229687-496a31ad1d1f?w=400&h=400&fit=crop'
        ]);

        // Add lots of reviews for Operator to make him #1
        $mountains = \App\Models\GunungModel::take(25)->get();
        foreach ($mountains as $index => $g) {
            ReviewModel::create([
                'user_id' => $operator->id_user,
                'gunung_id' => $g->id,
                'rating' => 5,
                'judul' => 'Official Survey: ' . $g->nama_gunung,
                'review' => 'Kami telah melakukan verifikasi jalur di ' . $g->nama_gunung . '. Jalur terpantau aman dan rambu-rambu sudah dipasang dengan lengkap.',
                'tanggal_pendakian' => Carbon::now()->subMonths(rand(1,12)),
                'helpful_count' => rand(100, 999)
            ]);

            // Add 2 photos per mountain to ramp up points
            for ($i=0; $i<2; $i++) {
                PhotoModel::create([
                    'user_id' => $operator->id_user,
                    'gunung_id' => $g->id,
                    'photo_path' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1200&fit=crop', 
                    'caption' => 'Verifikasi Jalur Official - ' . $g->nama_gunung . ' (Point ' . ($i+1) . ')',
                    'status' => 'approved'
                ]);
            }
        }
    }
}
