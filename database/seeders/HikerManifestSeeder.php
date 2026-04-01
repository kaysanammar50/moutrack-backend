<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HikerManifestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = \Carbon\Carbon::now();

        \App\Models\HikerManifest::create([
            'user_id' => 11,
            'gunung_id' => 1,
            'jalur_id' => 1,
            'booking_code' => 'MTR-12345',
            'check_in_at' => $now->copy()->subHours(5),
            'expected_return_at' => $now->copy()->addHours(2),
            'status' => 'hiking',
            'notes' => 'Grup 4 orang, peralatan lengkap.'
        ]);

        \App\Models\HikerManifest::create([
            'user_id' => 15,
            'gunung_id' => 2,
            'jalur_id' => 2,
            'booking_code' => 'MTR-67890',
            'check_in_at' => $now->copy()->subDays(1),
            'expected_return_at' => $now->copy()->subHours(2),
            'status' => 'overdue',
            'notes' => 'Belum ada kabar sejak kemarin sore.'
        ]);

        \App\Models\HikerManifest::create([
            'user_id' => 17,
            'gunung_id' => 3,
            'jalur_id' => 3,
            'booking_code' => 'MTR-99999',
            'check_in_at' => $now->copy()->subDays(2),
            'check_out_at' => $now->copy()->subDays(1),
            'expected_return_at' => $now->copy()->subDays(1),
            'status' => 'completed',
            'notes' => 'Pendakian aman terkendali.'
        ]);
    }
}
