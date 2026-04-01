<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\GunungModel;
use App\Models\ReviewModel;
use App\Models\PhotoModel;
use App\Models\SignalPoint;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SocialInteractionSeeder extends Seeder
{
    public function run()
    {
        error_log("🌱 Starting Social Interaction Seeder...");

        // FIX: Ensure ALL existing users have an avatar if they don't have one
        $noAvatarUsers = User::whereNull('avatar')->orWhere('avatar', '')->get();
        if ($noAvatarUsers->count() > 0) {
            $hijabAvatars = [
                'https://images.unsplash.com/photo-1589156229687-496a31ad1d1f?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1629813583597-2a5b672859ec?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1632731835703-a25e98586071?w=400&h=400&fit=crop'
            ];
            $maleAvatars = [
                'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop'
            ];
            foreach ($noAvatarUsers as $u) {
                $avatar = ($u->gender === 'P') ? $hijabAvatars[array_rand($hijabAvatars)] : $maleAvatars[array_rand($maleAvatars)];
                $u->update(['avatar' => $avatar]);
            }
            error_log("💡 Fixed " . $noAvatarUsers->count() . " users with missing avatars.");
        }

        // 0. Cleanup existing dummy data to avoid duplicates
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('signal_points')->truncate();
        DB::table('photo_likes')->truncate();
        DB::table('photo_comments')->truncate();
        DB::table('photos')->truncate();
        DB::table('reviews')->where('user_id', '>', 50)->delete(); // Keep admin/staff
        User::where('email', 'like', '%@example.com')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Create Dummy Users (Hikers) - Expanded to 50+ Unique Names
        $hikerNames = [
            'Rico Tampubolon', 'Siti Rahma', 'Budi Santoso', 'Lia Permata', 'Adit Wijaya',
            'Maya Putri', 'Deni Setiawan', 'Novi Lestari', 'Agus Ramadhan', 'Indah Sari',
            'Yudi Pratama', 'Eka Wahyuni', 'Feri Kurniawan', 'Dewi Anggraini', 'Rian Hidayat',
            'Putri Ayu', 'Bambang Utomo', 'Ani Suryani', 'Hendra Kusuma', 'Rina Marlina',
            'Taufik Hidayat', 'Wulan Dari', 'Doni Saputra', 'Siska Amelia', 'Andi Hakim',
            'Mega Silviana', 'Irfan Bachdim', 'Gita Gutawa', 'Kevin Sanjaya', 'Greysia Polii',
            'Budi Cahyadi', 'Santi Melani', 'Eko Prasetyo', 'Lusi Fitriani', 'Fajar Ramadhan',
            'Ratna Sari', 'Diki Wahyudi', 'Rina Amelia', 'Asep Saepul', 'Yanti Susanti',
            'Dani Kurnia', 'Mery Lestari', 'Agus Salim', 'Fitri Handayani', 'Heri Susanto',
            'Nina Kartika', 'Joni Iskandar', 'Dewi Persik', 'Baim Wong', 'Raffi Ahmad'
        ];

        $avatarsMale = [
            'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1513910367299-bce8d8a0ebf6?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1533227268428-f9ed0900fb3b?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1551632432-c735e7a030be?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1504257432389-52343af06ae3?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1488161628813-04466f872be2?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=400&h=400&fit=crop'
        ];

        $avatarsFemale = [
            'https://images.unsplash.com/photo-1589156229687-496a31ad1d1f?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1629813583597-2a5b672859ec?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1632731835703-a25e98586071?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1628191139360-4083564d03fd?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1614271804130-9759868770d1?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1628522695507-68b20e0e9095?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1590422509176-805c871ecf9f?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1614271790610-867c234a974b?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1633534578508-3603d6d6f228?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1628522695507-68b20e0e9145?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1628191138090-67c85854b73f?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1614271929944-8848c772e42b?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1533038590840-1cde6e668a91?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1506468203959-a06a860af7f0?w=400&h=400&fit=crop',
            'https://images.unsplash.com/photo-1541285168350-f9874a28c537?w=400&h=400&fit=crop'
        ];

        $femaleNames = ['Siti Rahma', 'Lia Permata', 'Maya Putri', 'Novi Lestari', 'Indah Sari', 'Eka Wahyuni', 'Dewi Anggraini', 'Putri Ayu', 'Ani Suryani', 'Rina Marlina', 'Wulan Dari', 'Siska Amelia', 'Mega Silviana', 'Gita Gutawa', 'Greysia Polii', 'Santi Melani', 'Lusi Fitriani', 'Ratna Sari', 'Rina Amelia', 'Yanti Susanti', 'Mery Lestari', 'Fitri Handayani', 'Nina Kartika'];

        $users = [];
        foreach ($hikerNames as $index => $name) {
            $username = strtolower(str_replace(' ', '', $name)) . ($index + 1);
            $gender = in_array($name, $femaleNames) ? 'P' : 'L';
            
            $avatar = ($gender === 'P') 
                ? $avatarsFemale[$index % count($avatarsFemale)] 
                : $avatarsMale[$index % count($avatarsMale)];

            $users[] = User::create([
                'username' => $username,
                'name' => $name,
                'email' => "{$username}@example.com",
                'password' => Hash::make('password'),
                'role' => 'user',
                'active' => 1,
                'member_since' => Carbon::now()->subMonths(rand(1, 24)),
                'hiking_level' => ['Beginner', 'Intermediate', 'Advanced', 'Expert'][rand(0, 3)],
                'gender' => $gender,
                'avatar' => $avatar,
                'created_at' => Carbon::now()->subMonths(rand(1, 12))
            ]);
        }

        error_log("✅ Created " . count($users) . " unique dummy hikers.");

        // 2. Generate Reviews & Ratings
        $mountains = GunungModel::all();
        $reviewTexts = [
            'Pemandangannya luar biasa, tracknya menantang tapi seru!',
            'Basecamp ramah, jalur pendakian terpelihara dengan baik.',
            'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!',
            'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.',
            'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.',
            'Jalur cukup licin kalau hujan, harap hati-hati gaes.',
            'Fasilitas air bersih di pos-pos tertentu sangat membantu.',
            'Puas banget, manajemen pendakiannya profesional.',
            'View sabananya juara! Ga sabar mau balik lagi.',
            'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!'
        ];

        foreach ($mountains as $gunung) {
            $reviewCount = rand(5, 10);
            $totalRating = 0;

            for ($i = 0; $i < $reviewCount; $i++) {
                $user = $users[rand(0, count($users) - 1)];
                $rating = rand(4, 5); 
                $totalRating += $rating;

                ReviewModel::create([
                    'user_id' => $user->id_user,
                    'gunung_id' => $gunung->id,
                    'rating' => $rating,
                    'judul' => 'Pengalaman di ' . $gunung->nama_gunung,
                    'review' => $reviewTexts[rand(0, count($reviewTexts) - 1)],
                    'tanggal_pendakian' => Carbon::now()->subDays(rand(1, 180)),
                    'helpful_count' => rand(0, 50),
                    'created_at' => Carbon::now()->subDays(rand(1, 30))
                ]);
            }

            if ($reviewCount > 0) {
                $gunung->rating_avg = $totalRating / $reviewCount;
                $gunung->total_reviews = $reviewCount;
                $gunung->save();
            }
        }

        error_log("✅ Generated reviews and updated ratings.");

        // 3. Create Active Trekking Signals for Kerinci (Demo Focus)
        $kerinci = GunungModel::find(14);
        if ($kerinci) {
            $activeHikers = array_slice($users, 0, 10);
            foreach ($activeHikers as $index => $hiker) {
                for ($p = 0; $p < 10; $p++) {
                    $offset = 0.001 * ($p + ($index * 2));
                    SignalPoint::create([
                        'user_id' => $hiker->id_user,
                        'gunung_id' => $kerinci->id,
                        'latitude' => $kerinci->latitude + $offset,
                        'longitude' => $kerinci->longitude + $offset,
                        'altitude' => 2000 + ($p * 100),
                        'accuracy' => rand(5, 10),
                        'status' => 'active',
                        'battery_level' => rand(30, 95),
                        'signal_strength' => rand(2, 4),
                        'created_at' => Carbon::now()->subMinutes((10 - $p) * 5),
                        'updated_at' => Carbon::now()
                    ]);
                }
            }
        }

        // 4. Generate Community Photos (Massive & Unique Collection)
        error_log("🖼️ Seeding massive unique community photos...");
        $captions = [
            'Menikmati matahari terbit di atas awan. #blessed',
            'Tracknya lumayan menguras tenaga, tapi sebanding dengan viewnya.',
            'Persiapan mendaki gunung minggu depan. Ada yang mau ikut?',
            'Kopi pagi ini terasa lebih nikmat di ketinggian.',
            'Jangan ambil apapun kecuali foto, jangan tinggalkan apapun kecuali jejak.',
            'Partner mendaki terbaik! @friend',
            'Keindahan alam Indonesia yang tak ada habisnya.',
            'Dinginnya menusuk tulang, tapi semangat tetap membara!',
            'Semoga bisa mampir ke sini lagi tahun depan.',
            'Kabut tipis menyelimuti jalur pendakian pagi ini.',
            'Istirahat sejenak sambil menikmati bekal di pos 4.',
            'Tenda kebanggaan di tengah sabana luas.',
            'Gunung adalah rumah kedua saya.',
            'Rindu suasana malam yang sunyi di gunung.',
            'Perjalanan ribuan mil dimulai dengan satu langkah pertama.',
            'Melihat dunia dari perspektif yang berbeda. #mountainview',
            'Terima kasih alam untuk ketenangan ini.',
            'Summit attack jam 2 pagi, rasanya luar biasa dingin!',
            'Menembus hutan hujan tropis yang lebat.',
            'Sabana yang luas membuat hati terasa lapang.'
        ];

        $communityImages = [
            'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1544198365-f5d60b6d8190?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1501555088652-021faa106b9b?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1526772662000-3f88f10405ff?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1533227268428-f9ed0900fb3b?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1516738901171-8eb4fc13bd20?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1533512930330-4ac35a5de3bd?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1502082553048-f009c37129b9?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1505144808419-1957a94ca61e?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1513584684374-8bdb74ec800b?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1494500764479-0c8f2919a3d8?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1511497584788-8767fe771d37?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1519331379826-f10be5486c6f?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1534067783941-51c9c23ecefd?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1515408320194-59643816c5b2?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1506060919459-002d73df419a?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1500311425619-a2e39fe9ed29?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1496692033406-cc837824c4f0?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1511216173041-ec157a28e18b?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1514467958097-4081c79e6107?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1518098268026-4e43b19b636f?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1521033332414-b1eb88701990?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1502790671504-542ad42d5174?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1532339142463-fd0a8d79ad44?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1519052537078-e6302a4968d4?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1493246507139-91e8bef99c02?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1502657877623-f66bf489d236?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1505224526312-64368469c1f4?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1490750967868-886a50dadc70?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1414016642750-7fdd78dc33d9?w=1200&fit=crop',
            'https://images.unsplash.com/photo-1498855926480-d9b44002eec0?w=1200&fit=crop'
        ];

        shuffle($communityImages); 

        for ($i = 0; $i < 50; $i++) {
            $user = $users[$i % count($users)]; // Cycle through all 50 unique users
            $gunung = $mountains->random();
            $photoPath = $communityImages[$i % count($communityImages)]; // Guaranteed 50 unique images, then cycles

            PhotoModel::create([
                'user_id' => $user->id_user,
                'gunung_id' => $gunung->id,
                'photo_path' => $photoPath,
                'caption' => $captions[rand(0, count($captions) - 1)] . " #{$gunung->nama_gunung}",
                'status' => 'approved',
                'created_at' => Carbon::now()->subMinutes($i * 15) // Spread out significantly
            ]);
        }
        error_log("✅ Generated 50 unique community photos.");

        error_log("🎉 Seeder completed successfully!");
    }
}
