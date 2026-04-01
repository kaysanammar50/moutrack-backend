<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

/**
 * ProductionDemoSeeder
 * 
 * Seeder for realistic exhibition/presentation data
 * Includes Indonesian mountains, realistic users, tracking data
 */
class ProductionDemoSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🚀 Starting Production Demo Data Seeding...');

        // 1. CREATE DEMO USERS
        $this->command->info('👤 Creating Demo Users...');
        
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin Mountrack',
            'username' => 'admin',
            'email' => 'admin@mountrack.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $sarId = DB::table('users')->insertGetId([
            'name' => 'Tim SAR Rinjani',
            'username' => 'sar_rinjani',
            'email' => 'sar@mountrack.id',
            'password' => Hash::make('sar123'),
            'role' => 'sar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $officerId = DB::table('users')->insertGetId([
            'name' => 'Petugas Pos Semeru',
            'username' => 'officer_semeru',
            'email' => 'officer@mountrack.id',
            'password' => Hash::make('officer123'),
            'role' => 'officer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Demo hikers with Indonesian names
        $hikerNames = [
            ['name' => 'Budi Santoso', 'username' => 'budihiking'],
            ['name' => 'Siti Nurhaliza', 'username' => 'sitiadventure'],
            ['name' => 'Andi Wijaya', 'username' => 'andimountain'],
            ['name' => 'Dewi Lestari', 'username' => 'dewitrail'],
            ['name' => 'Rama Prasetyo', 'username' => 'ramahiker'],
            ['name' => 'Fitri Handayani', 'username' => 'fitriclimb'],
            ['name' => 'Yoga Pratama', 'username' => 'yogasum mit'],
            ['name' => 'Indah Permata', 'username' => 'indahpeak'],
        ];

        $hikerIds = [];
        foreach ($hikerNames as $hiker) {
            $hikerIds[] = DB::table('users')->insertGetId([
                'name' => $hiker['name'],
                'username' => $hiker['username'],
                'email' => strtolower($hiker['username']) . '@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'created_at' => Carbon::now()->subDays(rand(30, 90)),
                'updated_at' => now(),
            ]);
        }

        // 2. CREATE INDONESIAN MOUNTAINS
        $this->command->info('🏔️  Creating Indonesian Mountains...');
        
        $mountains = [
            [
                'nama' => 'Gunung Rinjani',
                'tinggi' => 3726,
                'lokasi' => 'Lombok, Nusa Tenggara Barat',
                'desc' => "Gunung berapi kedua tertinggi di Indonesia dengan Danau Segara Anak yang memukau. Jalur pendakian melalui Senaru dan Sembalun menawarkan pemandangan spektakuler. Danau kawah berwarna biru kehijauan di ketinggian 2000 mdpl menjadi daya tarik utama.",
                'status' => 'buka', // Fixed: database uses 'buka'/'tutup' enum
                'lat' => -8.4113,
                'long' => 116.4573
            ],
            [
                'nama' => 'Gunung Semeru',
                'tinggi' => 3676,
                'lokasi' => 'Malang, Jawa Timur',
                'desc' => "Mahameru, puncak tertinggi Pulau Jawa yang legendaris. Terkenal dengan Danau Ranu Kumbolo yang biru jernih dan padang savana Oro-oro Ombo. Kawah Jonggring Saloko masih aktif dengan semburan asap periodik.",
                'status' => 'buka',
                'lat' => -8.108,
                'long' => 112.922
            ],
            [
                'nama' => 'Gunung Kerinci',
                'tinggi' => 3805,
                'lokasi' => 'Jambi, Sumatera Barat',
                'desc' => "Puncak tertinggi di Sumatera dan gunung berapi tertinggi di Indonesia. Dikelilingi hutan hujan tropis yang lebat di Taman Nasional Kerinci Seblat. Habitat Harimau Sumatera dan Flora endemik langka.",
                'status' => 'buka',
                'lat' => -1.697,
                'long' => 101.264
            ],
            [
                'nama' => 'Gunung Prau',
                'tinggi' => 2565,
                'lokasi' => 'Dieng, Jawa Tengah',
                'desc' => "Gunung dengan pemandangan Golden Sunrise terbaik se-Asia Tenggara. Bukit Teletubbies dengan rumput hijau lembut menjadi spot foto favorit. Jalur pendakian relatif mudah cocok untuk pendaki pemula.",
                'status' => 'buka',
                'lat' => -7.187,
                'long' => 109.930
            ],
            [
                'nama' => 'Gunung Bromo',
                'tinggi' => 2329,
                'lokasi' => 'Probolinggo, Jawa Timur',
                'desc' => "Ikon wisata Indonesia dengan lautan pasir dan kawah aktif yang mempesona. Sunrise dari Pananjakan menawarkan view spektakuler. Bagian dari Taman Nasional Bromo Tengger Semeru yang eksotis.",
                'status' => 'buka',
                'lat' => -7.942,
                'long' => 112.953
            ],
            [
                'nama' => 'Gunung Merbabu',
                'tinggi' => 3145,
                'lokasi' => 'Magelang-Boyolali, Jawa Tengah',
                'desc' => "Gunung dengan jalur pendakian alami melewati hutan pinus dan savana. Puncak Syarif dan Kenteng Songo menawarkan view 360 derajat. Bunga Edelweiss tumbuh liar di beberapa titik jalur.",
                'status' => 'tutup', // Demo: Satu gunung tutup untuk variety
                'lat' => -7.455,
                'long' => 110.440
            ],
        ];

        $mountainIds = [];
        foreach ($mountains as $m) {
            $id = DB::table('gunungs')->insertGetId([
                'nama_gunung' => $m['nama'],
                'tinggi_mdpl' => $m['tinggi'],
                'lokasi' => $m['lokasi'],
                'deskripsi' => $m['desc'],
                'status' => $m['status'],
                'latitude' => $m['lat'],
                'longitude' => $m['long'],
                'created_at' => now()->subMonths(rand(1, 6)),
                'updated_at' => now(),
            ]);
            $mountainIds[] = $id;
            
            $this->command->info("  ✓ {$m['nama']} - {$m['tinggi']}mdpl");
        }

        // Set officer/SAR mountains
        if (count($mountainIds) >= 2) {
            DB::table('users')->where('id_user', $sarId)->update(['gunung_id' => $mountainIds[0]]); // Rinjani
            DB::table('users')->where('id_user', $officerId)->update(['gunung_id' => $mountainIds[1]]); // Semeru
        }

        // 3. CREATE REVIEWS
        $this->command->info('⭐ Creating Reviews...');
        $reviewTexts = [
            "Pemandangan luar biasa! Perjalanan yang melelahkan tapi sangat worth it. Danau Segara Anak indah sekali.",
            "Jalur pendakian cukup menantang, persiapan fisik penting. Guide lokal sangat membantu dan ramah.",
            "Sunrise dari puncak spektakuler! Angin kencang tapi view-nya bikin lupa capek mendaki.",
            "Track bagus, pemandangan savana cantik. Air cukup tersedia di beberapa pos.",
            "Pendakian favorit! Tidak terlalu sulit tapi tetap menantang. Cocok untuk pemula yang ingin naik level.",
        ];

        foreach ($hikerIds as $index => $uid) {
            if ($index < 5) { // 5 hikers buat review
                $mountainId = $mountainIds[array_rand($mountainIds)];
                DB::table('reviews')->insert([
                    'user_id' => $uid,
                    'gunung_id' => $mountainId,
                    'rating' => rand(4, 5),
                    'review' => $reviewTexts[array_rand($reviewTexts)],
                    'is_approved' => true,
                    'created_at' => Carbon::now()->subDays(rand(1, 30)),
                    'updated_at' => now(),
                ]);
            }
        }

        // 4. CREATE SIGNAL TRACKING (Active Hiker Demo)
        $this->command->info('📡 Creating Tracking Signal Points...');
        $activeHiker = $hikerIds[0]; // Budi Santoso sedang mendaki Rinjani
        $startLat = -8.4113;
        $startLng = 116.4573;
        
        for ($i = 0; $i < 15; $i++) {
            $currentLat = $startLat + ($i * 0.0002); // Simulate movement
            $currentLng = $startLng + ($i * 0.0001);
            
            DB::table('signal_points')->insert([
                'user_id' => $activeHiker,
                'gunung_id' => $mountainIds[0], // Rinjani
                'latitude' => $currentLat,
                'longitude' => $currentLng,
                'altitude' => 1500 + ($i * 100), // Rising altitude
                'accuracy' => 10.0,
                'status' => 'active',
                'battery_level' => 100 - ($i * 3),
                'created_at' => Carbon::now()->subMinutes(15 - $i),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Production Demo Data Seeded Successfully!');
        $this->command->info('');
        $this->command->info('📊 Summary:');
        $this->command->info("  - " . count($hikerIds) . " Demo Hikers");
        $this->command->info("  - " . count($mountainIds) . " Indonesian Mountains");
        $this->command->info("  - 5 Reviews from community");
        $this->command->info("  - 15 GPS tracking points (live demo)");
        $this->command->info('');
        $this->command->info('🔐 Login Credentials:');
        $this->command->info('  Admin: admin@mountrack.id / admin123');
        $this->command->info('  SAR: sar@mountrack.id / sar123');
        $this->command->info('  Officer: officer@mountrack.id / officer123');
    }
}
