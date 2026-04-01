<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Faker\Factory as Faker;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');

        // 1. Create Key Users (Admin, Officer, SAR, Hiker)
        $this->command->info('Creating Demo Users...');
        
        // Admin
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@mountrack.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Officer (Pos Rinjani)
        $officerId = DB::table('users')->insertGetId([
            'name' => 'Petugas Rinjani',
            'username' => 'officer_rinjani',
            'email' => 'officer@mountrack.com',
            'password' => Hash::make('password'),
            'role' => 'officer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // SAR Team
        $sarId = DB::table('users')->insertGetId([
            'name' => 'SAR Team Alpha',
            'username' => 'sar_team',
            'email' => 'sar@mountrack.com',
            'password' => Hash::make('password'),
            'role' => 'sar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Demo Hikers (Users)
        $hikerIds = [];
        for ($i = 0; $i < 10; $i++) {
            $hikerIds[] = DB::table('users')->insertGetId([
                'name' => $faker->name,
                'username' => $faker->userName,
                'email' => $faker->email,
                'password' => Hash::make('password'),
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Create Mountains
        $this->command->info('Creating Mountains...');
        
        $mountains = [
            [
                'nama' => 'Gunung Rinjani',
                'tinggi' => 3726,
                'lokasi' => 'Lombok, Nusa Tenggara Barat',
                'desc' => 'Gunung berapi kedua tertinggi di Indonesia dengan pemandangan Danau Segara Anak yang menakjubkan.',
                'status' => 'OPEN',
                'lat' => -8.4113,
                'long' => 116.4573
            ],
            [
                'nama' => 'Gunung Semeru',
                'tinggi' => 3676,
                'lokasi' => 'Malang, Jawa Timur',
                'desc' => 'Atap Pulau Jawa, terkenal dengan Puncak Mahameru dan Danau Ranu Kumbolo.',
                'status' => 'CLOSED', // Demo status closed
                'lat' => -8.108,
                'long' => 112.922
            ],
            [
                'nama' => 'Gunung Kerinci',
                'tinggi' => 3805,
                'lokasi' => 'Jambi, Sumatera Barat',
                'desc' => 'Gunung berapi tertinggi di Indonesia, dikelilingi hutan hujan tropis Taman Nasional Kerinci Seblat.',
                'status' => 'OPEN',
                'lat' => -1.697,
                'long' => 101.264
            ],
            [
                'nama' => 'Gunung Prau',
                'tinggi' => 2565,
                'lokasi' => 'Dieng, Jawa Tengah',
                'desc' => 'Terkenal dengan Golden Sunrise terbaik se-Asia Tenggara dan bukit Teletubbies.',
                'status' => 'OPEN',
                'lat' => -7.187,
                'long' => 109.930
            ]
        ];

        $mountainIds = [];
        foreach ($mountains as $m) {
            $id = DB::table('gunungs')->insertGetId([
                'nama_gunung' => $m['nama'],
                'tinggi_mdpl' => $m['tinggi'], // Kolom yang benar: tinggi_mdpl
                'lokasi' => $m['lokasi'],
                'deskripsi' => $m['desc'],
                'status' => $m['status'],
                'latitude' => $m['lat'],
                'longitude' => $m['long'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $mountainIds[] = $id;
        }

        // Set officer mountain
        DB::table('users')->where('id_user', $officerId)->update(['gunung_id' => $mountainIds[0]]);

        // 3. Create Reviews
        $this->command->info('Creating Reviews...');
        foreach ($hikerIds as $uid) {
            if (rand(0, 1)) {
                DB::table('reviews')->insert([
                    'user_id' => $uid,
                    'gunung_id' => $mountainIds[array_rand($mountainIds)],
                    'rating' => rand(4, 5),
                    'review' => $faker->paragraph,
                    'is_approved' => true,
                    'created_at' => $faker->dateTimeBetween('-1 month', 'now'),
                    'updated_at' => now(),
                ]);
            }
        }

        // 4. Create Signal Points (Tracking Demo)
        $this->command->info('Creating Tracking Data...');
        $activeHiker = $hikerIds[0]; // Hiker pertama sedang mendaki Rinjani
        $startLat = -8.4113;
        $startLng = 116.4573;
        
        for ($i = 0; $i < 20; $i++) {
            // Simulate movement
            $currentLat = $startLat + ($i * 0.0001);
            $currentLng = $startLng + ($i * 0.0001);
            
            DB::table('signal_points')->insert([
                'user_id' => $activeHiker,
                'gunung_id' => $mountainIds[0],
                'latitude' => $currentLat,
                'longitude' => $currentLng,
                'altitude' => 1000 + ($i * 50),
                'accuracy' => 10.0,
                'status' => 'active',
                'battery_level' => 100 - $i,
                'created_at' => Carbon::now()->subMinutes(20 - $i),
                'updated_at' => Carbon::now(),
            ]);
        }

        // 5. Create Photos (Community) - Using Unsplash URLs for demo
        $this->command->info('Creating Photo Gallery...');
        $photoUrls = [
            'https://images.unsplash.com/photo-1551632811-561732d1e306?w=800&q=80', // Hiking
            'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&q=80', // Mountain
            'https://images.unsplash.com/photo-1501555088652-021faa106b9b?w=800&q=80', // Gear
            'https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?w=800&q=80', // Summit
        ];

        // Karena kita tidak bisa download image real di seeder tanpa internet akses di production kadang,
        // Kita simpan path dummy saja, tapi di view kita sudah handle kalau null
        // Untuk demo local, kita anggap file ada atau gunakan placeholder logic di view
        
        foreach ($hikerIds as $index => $uid) {
            if ($index < 5) { // 5 hikers upload photos
                DB::table('photos')->insert([
                    'user_id' => $uid,
                    'gunung_id' => $mountainIds[array_rand($mountainIds)],
                    'file_path' => 'demo/photo_' . $index . '.jpg', // Dummy path
                    'caption' => $faker->sentence,
                    'created_at' => $faker->dateTimeBetween('-1 month', 'now'),
                    'updated_at' => now(),
                ]);
            }
        }
        
        // 6. SOS Alert (Demo Emergency)
        $this->command->info('Creating SOS Demo...');
        DB::table('sos_alerts')->insert([
            'user_id' => $activeHiker,
            'gunung_id' => $mountainIds[0],
            'latitude' => -8.4120,
            'longitude' => 116.4580,
            'status' => 'pending',
            'message' => 'Emergency: Leg inquiry at Pos 2',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Demo Data Seeded Successfully! 🚀');
    }
}
