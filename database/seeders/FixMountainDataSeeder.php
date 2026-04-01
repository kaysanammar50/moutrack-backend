<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\GunungModel;
use App\Models\PhotoModel;
use App\Models\User;
use Carbon\Carbon;

class FixMountainDataSeeder extends Seeder
{
    public function run()
    {
        // 1. UPDATE FOTO GUNUNG
        $mountains = [
            'Gunung Leuser' => 'https://images.unsplash.com/photo-1589552637213-911b33273397?auto=format&fit=crop&w=800&q=80',
            'Gunung Agung' => 'https://images.unsplash.com/photo-1571401835393-8c5f35328320?auto=format&fit=crop&w=800&q=80',
            'Gunung Lawu' => 'https://images.unsplash.com/photo-1628186105080-6927dcc3bdde?auto=format&fit=crop&w=800&q=80',
            'Gunung Pangrango' => 'https://images.unsplash.com/photo-1624328246835-d22756082260?auto=format&fit=crop&w=800&q=80',
            'Gunung Tambora' => 'https://images.unsplash.com/photo-1518182170546-07661addf1e9?auto=format&fit=crop&w=800&q=80',
            'Gunung Raung' => 'https://images.unsplash.com/photo-1582239454848-0d1217e997d9?auto=format&fit=crop&w=800&q=80',
            'Gunung Papandayan' => 'https://images.unsplash.com/photo-1596409848520-255d14065666?auto=format&fit=crop&w=800&q=80',
            'Gunung Salak' => 'https://images.unsplash.com/photo-1634882143098-b86e08920153?auto=format&fit=crop&w=800&q=80',
            'Gunung Welirang' => 'https://images.unsplash.com/photo-1621532845239-2b0200845a96?auto=format&fit=crop&w=800&q=80',
            'Gunung Latimojong' => 'https://images.unsplash.com/photo-1605556201387-9bb19d08eaba?auto=format&fit=crop&w=800&q=80',
            'Gunung Gede' => 'https://images.unsplash.com/photo-1624328246835-d22756082260?auto=format&fit=crop&w=800&q=80',
            'Gunung Cikuray' => 'https://images.unsplash.com/photo-1628186105080-6927dcc3bdde?auto=format&fit=crop&w=800&q=80',
            'Gunung Ceremai' => 'https://images.unsplash.com/photo-1600609842388-3e4b789945b9?auto=format&fit=crop&w=800&q=80', // Unique for Ceremai
        ];

        foreach ($mountains as $name => $url) {
            GunungModel::where('nama_gunung', $name)->update(['foto' => $url]);
            $this->command->info("Updated photo for $name");
        }

        // 2. SEED COMMUNITY PHOTOS (Agar galeri tidak kosong)
        $users = User::pluck('id_user')->toArray();
        if (empty($users)) {
            $this->command->error("No users found! skipping community photos.");
            return;
        }

        $captions = [
            "Pemandangan pagi yang luar biasa! 😍",
            "Akhirnya sampai puncak juga 🏔️",
            "Jalur pendakian yang sangat menantang 💪",
            "Kabut tebal tapi tetap semangat",
            "Sunrise terbaik yang pernah saya lihat ✨"
        ];

        foreach ($mountains as $name => $url) {
            $gunung = GunungModel::where('nama_gunung', $name)->first();
            
            if ($gunung) {
                // Buat 3 foto per gunung
                for ($i = 0; $i < 3; $i++) {
                    PhotoModel::create([
                        'user_id' => $users[array_rand($users)],
                        'gunung_id' => $gunung->id,
                        'photo_path' => $url, // Reuse URL gunung untuk hemat waktu (simulasi)
                        'caption' => $captions[array_rand($captions)],
                        'status' => 'approved',
                        'created_at' => Carbon::now()->subDays(rand(1, 30)),
                    ]);
                }
                $this->command->info("Seeded 3 community photos for $name");
            }
        }
    }
}
