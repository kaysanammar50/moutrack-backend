<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HazardZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\HazardZone::create([
            'gunung_id' => 14, // Gunung Kerinci
            'name' => 'Kawah Aktif (Zona Beracun)',
            'type' => 'forbidden',
            'latitude' => -1.69600000,
            'longitude' => 101.26300000,
            'radius_meter' => 250,
            'description' => 'Area kawah dengan gas beracun tinggi. Dilarang keras mendekat!',
            'is_active' => true
        ]);

        \App\Models\HazardZone::create([
            'gunung_id' => 14,
            'name' => 'Patahan Tebing (Rata Matahari)',
            'type' => 'danger',
            'latitude' => -1.69300000,
            'longitude' => 101.26100000,
            'radius_meter' => 150,
            'description' => 'Area rawan longsor saat hujan lebat. Gunakan jalur alternatif.',
            'is_active' => true
        ]);

        \App\Models\HazardZone::create([
            'gunung_id' => 14,
            'name' => 'Sarang Lebat (Lebah Hutan)',
            'type' => 'caution',
            'latitude' => -1.69000000,
            'longitude' => 101.25800000,
            'radius_meter' => 100,
            'description' => 'Waspada serangan lebah hutan di area ini.',
            'is_active' => true
        ]);
    }
}
