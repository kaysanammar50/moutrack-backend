<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\GunungModel;
use Carbon\Carbon;

class AdditionalMountainsDetailsSeeder extends Seeder
{
    public function run()
    {
        // 1. STANDARD GEARS (Insert if not exists)
        $this->command->info('🎒 Seeding Standard Gears...');
        $gears = [
            ['nama_gear' => 'Carrier / Tas Gunung', 'kategori' => 'Perlengkapan Dasar', 'deskripsi' => 'Minimal 60L untuk pendakian > 2 hari'],
            ['nama_gear' => 'Tenda Dome', 'kategori' => 'Shelter', 'deskripsi' => 'Double layer, tahan badai'],
            ['nama_gear' => 'Sleeping Bag', 'kategori' => 'Tidur', 'deskripsi' => 'Rating comfort 10 derajat Celcius'],
            ['nama_gear' => 'Matras', 'kategori' => 'Tidur', 'deskripsi' => 'Alumunium foil atau busa'],
            ['nama_gear' => 'Jaket Waterproof', 'kategori' => 'Pakaian', 'deskripsi' => 'Wajib anti angin dan hujan'],
            ['nama_gear' => 'Sepatu Trekking', 'kategori' => 'Alas Kaki', 'deskripsi' => 'Sol vibram, menutupi mata kaki'],
            ['nama_gear' => 'Headlamp', 'kategori' => 'Penerangan', 'deskripsi' => 'Wajib bawa baterai cadangan'],
            ['nama_gear' => 'Logistik / Makanan', 'kategori' => 'Konsumsi', 'deskripsi' => 'Cukup untuk durasi pendakian + cadangan'],
            ['nama_gear' => 'Air Minum', 'kategori' => 'Konsumsi', 'deskripsi' => 'Minimal 3-4 liter per orang'],
            ['nama_gear' => 'P3K Pribadi', 'kategori' => 'Medis', 'deskripsi' => 'Obat-obatan pribadi wajib'],
            ['nama_gear' => 'Trash Bag', 'kategori' => 'Kebersihan', 'deskripsi' => 'Bawa turun sampahmu!'],
        ];

        $gearMap = []; // Name -> ID
        foreach ($gears as $g) {
            $existing = DB::table('gears')->where('nama_gear', $g['nama_gear'])->first();
            if (!$existing) {
                $id = DB::table('gears')->insertGetId(array_merge($g, ['created_at' => now(), 'updated_at' => now()]));
                $gearMap[$g['nama_gear']] = $id;
            } else {
                $gearMap[$g['nama_gear']] = $existing->id;
            }
        }

        // 2. MOUNTAIN TRAILS (JALUR) & GEAR REQUIREMENTS
        $this->command->info('🏔️  Seeding Trails & Gear Requirements...');
        
        $mountains = GunungModel::all();
        
        // Define specific trails for some famous mountains
        $specificTrails = [
            'Gunung Gede' => [
                ['nama_jalur' => 'Jalur Cibodas', 'estimasi_waktu' => '7-10 Jam', 'tingkat_kesulitan' => 'Sedang', 'deskripsi' => 'Jalur paling populer dengan pemandangan air terjun Cibeureum dan air panas.'],
                ['nama_jalur' => 'Jalur Gunung Putri', 'estimasi_waktu' => '6-8 Jam', 'tingkat_kesulitan' => 'Sulit', 'deskripsi' => 'Jalur lebih pendek namun terjal, langsung tembus Alun-alun Suryakencana.'],
                ['nama_jalur' => 'Jalur Selabintana', 'estimasi_waktu' => '9-12 Jam', 'tingkat_kesulitan' => 'Sangat Sulit', 'deskripsi' => 'Jalur terpanjang dan paling liar, banyak pacet.']
            ],
            'Gunung Rinjani' => [
                ['nama_jalur' => 'Jalur Sembalun', 'estimasi_waktu' => '3-4 Hari', 'tingkat_kesulitan' => 'Sangat Sulit', 'deskripsi' => 'Jalur savana terbuka, panas terik namun landai di awal. Jalur utama menuju puncak.'],
                ['nama_jalur' => 'Jalur Senaru', 'estimasi_waktu' => '3-4 Hari', 'tingkat_kesulitan' => 'Sulit', 'deskripsi' => 'Melewati hutan hujan lebat, langsung turun ke Danau Segara Anak.']
            ],
            'Gunung Semeru' => [
                ['nama_jalur' => 'Jalur Ranu Pani', 'estimasi_waktu' => '2-3 Hari', 'tingkat_kesulitan' => 'Sangat Sulit', 'deskripsi' => 'Satu-satunya jalur resmi. Melewati Ranu Kumbolo, Oro-oro Ombo, Kalimati. Summit attack berat pasir.']
            ],
            'Gunung Kerinci' => [
                ['nama_jalur' => 'Jalur Kersik Tuo', 'estimasi_waktu' => '2 Hari', 'tingkat_kesulitan' => 'Sulit', 'deskripsi' => 'Jalur populer melewati kebun teh dan hutan lebat. Puncak Indrapura tertinggi di Sumatera.']
            ],
            'Gunung Prau' => [
                ['nama_jalur' => 'Jalur Patak Banteng', 'estimasi_waktu' => '2-3 Jam', 'tingkat_kesulitan' => 'Mudah', 'deskripsi' => 'Jalur sejuta umat, cepat sampai puncak.']
            ],
            'Gunung Merbabu' => [
                ['nama_jalur' => 'Jalur Selo', 'estimasi_waktu' => '6-8 Jam', 'tingkat_kesulitan' => 'Sedang', 'deskripsi' => 'Pemandangan sabana indah, favorit pendaki.'],
                ['nama_jalur' => 'Jalur Suwanting', 'estimasi_waktu' => '8-10 Jam', 'tingkat_kesulitan' => 'Sulit', 'deskripsi' => 'Trek panjang dan minim air, tapi view juara.']
            ]
        ];

        // Generic trails for others to ensure data exists
        $genericTrails = [
            ['nama_jalur' => 'Jalur Utama', 'estimasi_waktu' => '6-8 Jam', 'tingkat_kesulitan' => 'Sedang', 'deskripsi' => 'Jalur pendakian umum yang sering dilalui pendaki.'],
            ['nama_jalur' => 'Jalur Lintas', 'estimasi_waktu' => '7-9 Jam', 'tingkat_kesulitan' => 'Sulit', 'deskripsi' => 'Jalur alternatif dengan medan yang lebih bervariasi.']
        ];

        foreach ($mountains as $m) {
            // Check if triggers exist
            $exists = DB::table('jalurs')->where('gunung_id', $m->id)->exists();
            if (!$exists) {
                // Determine trails
                $trails = $specificTrails[$m->nama_gunung] ?? $genericTrails;
                
                foreach ($trails as $t) {
                    DB::table('jalurs')->insert([
                        'gunung_id' => $m->id,
                        'nama_jalur' => $t['nama_jalur'],
                        'estimasi_waktu' => $t['estimasi_waktu'],
                        'tingkat_kesulitan' => $t['tingkat_kesulitan'],
                        'deskripsi' => $t['deskripsi'],
                        'foto_peta' => 'https://example.com/map_placeholder.jpg',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                $this->command->info("  ✓ Trails added for {$m->nama_gunung}");
            }

            // LINK GEARS (GUNUNG_GEAR)
            $gearExists = DB::table('gunung_gear')->where('gunung_id', $m->id)->exists();
            if (!$gearExists) {
                foreach ($gearMap as $gearName => $gearId) {
                    DB::table('gunung_gear')->insert([
                        'gunung_id' => $m->id,
                        'gear_id' => $gearId,
                        'trip_type' => 'both',
                        'min_quantity' => 1,
                        'unit' => 'pcs',
                        'is_per_day' => false,
                        'status' => 'Wajib',
                        'catatan_khusus' => $gearName == 'Tenda Dome' ? 'Kapasitas sesuaikan tim' : null,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
                 $this->command->info("  ✓ Gears linked for {$m->nama_gunung}");
            }
        }
    }
}
