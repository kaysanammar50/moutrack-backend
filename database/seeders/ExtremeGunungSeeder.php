<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExtremeGunungSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // 1. Insert Gunung Puncak Jaya (Carstensz Pyramid)
        $gunungId = DB::table('gunungs')->insertGetId([
            'nama_gunung' => 'Puncak Jaya (Carstensz Pyramid)',
            'tinggi_mdpl' => 4884,
            'lokasi' => 'Papua Tengah',
            'deskripsi' => 'Puncak Jaya atau Carstensz Pyramid adalah puncak tertinggi di Indonesia dan satu-satunya tempat di Indonesia yang tertutup salju abadi. Medannya sangat teknikal dan membutuhkan keahlian panjat tebing serta peralatan khusus.',
            'foto' => null, // Bisa diisi manual via admin panel
            'rating_avg' => 5.0,
            'total_reviews' => 5,
            'status' => 'buka',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Insert Jalur Normal (Sugapa) - Ekstrem
        DB::table('jalurs')->insert([
            'gunung_id' => $gunungId,
            'nama_jalur' => 'Jalur Sugapa (Intan Jaya)',
            'estimasi_waktu' => '5-6 Hari',
            'tingkat_kesulitan' => 'Ekstrem',
            'deskripsi' => 'Jalur pendakian yang sangat panjang melewati hutan hujan tropis lebat, sungai deras, dan tebing curam. Membutuhkan fisik yang sangat prima dan guide profesional.',
            'foto_peta' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        // 3. Insert Jalur Tambang (Freeport) - Ekstrem (Restricted)
        DB::table('jalurs')->insert([
            'gunung_id' => $gunungId,
            'nama_jalur' => 'Jalur Tembagapura',
            'estimasi_waktu' => '1-2 Hari',
            'tingkat_kesulitan' => 'Ekstrem',
            'deskripsi' => 'Akses melalui area tambang Freeport. Sangat dibatasi dan memerlukan izin khusus yang sangat sulit didapatkan.',
            'foto_peta' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->command->info('Berhasil menambahkan Puncak Jaya (Ekstrem)!');
    }
}
