<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GunungModel;
use App\Models\AturanModel;
use App\Models\KontakDaruratModel;
use App\Models\GuidesModel;
use App\Models\Gear;
use Illuminate\Support\Facades\DB;

class ProductionDataSeeder extends Seeder
{
    public function run()
    {
        $gunungs = GunungModel::all();
        
        // 1. Ensure Standard Gears exist
        $standardGears = [
            ['nama_gear' => 'Carrier 60L', 'kategori' => 'Tas', 'deskripsi' => 'Tas punggung kapasitas besar untuk pendakian multiday.'],
            ['nama_gear' => 'Sepatu Gunung', 'kategori' => 'Alas Kaki', 'deskripsi' => 'Sepatu dengan grip kuat dan support ankle.'],
            ['nama_gear' => 'Tenda Dome 4P', 'kategori' => 'Tempat Tinggal', 'deskripsi' => 'Tenda kapasitas 4 orang, double layer.'],
            ['nama_gear' => 'Sleeping Bag', 'kategori' => 'Tidur', 'deskripsi' => 'SB polar atau dacron untuk suhu dingin.'],
            ['nama_gear' => 'Matras Alumunium', 'kategori' => 'Tidur', 'deskripsi' => 'Alas tidur penahan dingin dari tanah.'],
            ['nama_gear' => 'Kompor Camping', 'kategori' => 'Memasak', 'deskripsi' => 'Kompor portable gas hi-cook.'],
            ['nama_gear' => 'Nesting Set', 'kategori' => 'Memasak', 'deskripsi' => 'Peralatan masak susun aluminium.'],
            ['nama_gear' => 'Jaket Waterproof', 'kategori' => 'Pakaian', 'deskripsi' => 'Jaket penahan angin dan air.'],
            ['nama_gear' => 'Headlamp', 'kategori' => 'Penerangan', 'deskripsi' => 'Lampu kepala untuk aktivitas malam.'],
            ['nama_gear' => 'Jas Hujan Ponco', 'kategori' => 'Pelindung', 'deskripsi' => 'Pelindung hujan darurat.'],
            ['nama_gear' => 'Trekking Pole', 'kategori' => 'Alat Bantu', 'deskripsi' => 'Tongkat bantu pendakian.'],
            ['nama_gear' => 'First Aid Kit', 'kategori' => 'Keamanan', 'deskripsi' => 'Kotak P3K standar pendakian.'],
            ['nama_gear' => 'Powerbank 20k mAh', 'kategori' => 'Elektronik', 'deskripsi' => 'Cadangan daya untuk HP/Headlamp.'],
        ];

        foreach ($standardGears as $gData) {
            Gear::firstOrCreate(['nama_gear' => $gData['nama_gear']], $gData);
        }

        $allGears = Gear::all();

        foreach ($gunungs as $gunung) {
            // 2. Add Aturan if empty
            if ($gunung->aturans()->count() == 0) {
                AturanModel::create([
                    'gunung_id' => $gunung->id,
                    'aturan' => "1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss",
                    'persyaratan' => "Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian",
                    'biaya' => 25000
                ]);
            }

            // 3. Add Kontak Darurat if empty
            if ($gunung->hasMany(KontakDaruratModel::class, 'gunung_id')->count() == 0) {
                KontakDaruratModel::create([
                    'gunung_id' => $gunung->id,
                    'nama_pos' => 'Basecamp Pusat ' . $gunung->nama_gunung,
                    'no_telp' => '08' . rand(111111111, 999999999),
                    'latitude' => $gunung->latitude + 0.01,
                    'longitude' => $gunung->longitude + 0.01
                ]);
            }

            // 4. Add Guides if empty
            if ($gunung->guides()->count() == 0) {
                $names = ['Budi', 'Andi', 'Slamet', 'Agus', 'Wawan'];
                for ($i=0; $i < 2; $i++) { 
                    GuidesModel::create([
                        'gunung_id' => $gunung->id,
                        'nama_guide' => $names[rand(0,4)] . ' ' . $gunung->nama_gunung,
                        'kontak' => '08' . rand(111111111, 999999999),
                        'bahasa_dikuasai' => 'Indonesia, Local',
                        'pengalaman' => rand(3, 15) . ' Tahun',
                        'rating' => rand(4, 5)
                    ]);
                }
            }

            // 5. Sync Gears (Peralatan Wajib)
            // Attach random 5-8 gears to each mountain
            $gearIds = $allGears->random(rand(5, 8))->pluck('id');
            $syncData = [];
            foreach ($gearIds as $id) {
                $syncData[$id] = [
                    'status' => 'Wajib',
                    'catatan_khusus' => 'Pastikan dalam kondisi baik sebelum berangkat',
                    'trip_type' => 'both',
                    'min_quantity' => 1,
                    'unit' => 'Pcs',
                    'is_per_day' => false
                ];
            }
            $gunung->gears()->syncWithoutDetaching($syncData);
        }
    }
}
