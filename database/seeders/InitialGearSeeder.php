<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gear;
use App\Models\GunungModel;

class InitialGearSeeder extends Seeder
{
    public function run()
    {
        $gears = [
            [
                'nama_gear' => 'Jaket Gunung',
                'kategori' => 'Pakaian',
                'deskripsi' => 'Jaket windbreaker atau waterproof untuk menahan dingin.',
            ],
            [
                'nama_gear' => 'Sepatu Gunung',
                'kategori' => 'Pakaian',
                'deskripsi' => 'Sepatu dengan grip yang baik untuk medan tanah/pasir.',
            ],
            [
                'nama_gear' => 'Tenda',
                'kategori' => 'Perlengkapan Camp',
                'deskripsi' => 'Tenda kapasitas sesuai jumlah personil.',
            ],
            [
                'nama_gear' => 'Matras',
                'kategori' => 'Perlengkapan Camp',
                'deskripsi' => 'Alas tidur untuk isolasi panas bumi.',
            ],
            [
                'nama_gear' => 'Kompor & Gas',
                'kategori' => 'Logistik',
                'deskripsi' => 'Alat masak portable.',
            ],
            [
                'nama_gear' => 'Air Minum',
                'kategori' => 'Logistik',
                'deskripsi' => 'Air untuk minum dan memasak.',
            ],
            [
                'nama_gear' => 'Logistik Makanan',
                'kategori' => 'Logistik',
                'deskripsi' => 'Bahan makanan secukupnya.',
            ],
            [
                'nama_gear' => 'Raincoat / Jas Hujan',
                'kategori' => 'Pakaian',
                'deskripsi' => 'Wajib dibawa untuk antisipasi hujan.',
            ],
        ];

        $createdGears = [];
        foreach ($gears as $g) {
            $createdGears[] = Gear::firstOrCreate(['nama_gear' => $g['nama_gear']], $g);
        }

        // Link to Bromo
        $bromo = GunungModel::where('nama_gunung', 'like', '%Bromo%')->first();
        if ($bromo) {
            foreach ($createdGears as $gear) {
                $tripType = 'both';
                $isPerDay = false;
                $minQty = 1;
                $unit = 'Pcs';

                if (in_array($gear->nama_gear, ['Tenda', 'Matras'])) {
                    $tripType = 'camp';
                }

                $isLogistik = \Illuminate\Support\Str::contains(strtolower($gear->nama_gear), ['air', 'makanan', 'mie', 'logistik', 'beras', 'telur']);

                if ($isLogistik) {
                    $isPerDay = true;
                    $minQty = (\Illuminate\Support\Str::contains(strtolower($gear->nama_gear), 'air')) ? 2 : 1;
                    $unit = (\Illuminate\Support\Str::contains(strtolower($gear->nama_gear), 'air')) ? 'Liter' : 'Paket';
                }

                $bromo->gears()->syncWithoutDetaching([
                    $gear->id => [
                        'status' => 'Wajib',
                        'trip_type' => $tripType,
                        'min_quantity' => $minQty,
                        'unit' => $unit,
                        'is_per_day' => $isPerDay,
                        'catatan_khusus' => 'Pastikan dalam kondisi baik dan cukup untuk durasi pendakian.',
                    ]
                ]);
            }
        }
    }
}
