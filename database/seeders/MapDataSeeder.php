<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MapDataSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // 1. KERINCI (ID 14) - Jalur Kersik Tuo
            [
                'jalur_id' => 14,
                'name' => 'Jalur Kersik Tuo',
                'coords' => [
                    [101.2831, -1.7758], // Tugu Macan
                    [101.2592, -1.7483], // Pintu Rimba
                    [101.2600, -1.7406], // Pos 1
                    [101.2603, -1.7347], // Pos 2
                    [101.2622, -1.7289], // Pos 3
                    [101.2636, -1.7203], // Shelter 1
                    [101.2678, -1.7094], // Shelter 2
                    [101.2669, -1.7056], // Shelter 3
                    [101.2655, -1.7011], // Tugu Yudha
                    [101.2642, -1.6967], // Puncak
                ],
                'checkpoints' => [
                    ['name' => 'Tugu Macan', 'lat' => -1.7758, 'lng' => 101.2831, 'alt' => 1519, 'type' => 'gate'],
                    ['name' => 'Pintu Rimba', 'lat' => -1.7483, 'lng' => 101.2592, 'alt' => 1800, 'type' => 'pos'],
                    ['name' => 'Pos 1', 'lat' => -1.7406, 'lng' => 101.2600, 'alt' => 1915, 'type' => 'pos'],
                    ['name' => 'Pos 2', 'lat' => -1.7347, 'lng' => 101.2603, 'alt' => 2020, 'type' => 'pos'],
                    ['name' => 'Pos 3 (Air)', 'lat' => -1.7289, 'lng' => 101.2622, 'alt' => 2211, 'type' => 'water_source'],
                    ['name' => 'Shelter 1', 'lat' => -1.7203, 'lng' => 101.2636, 'alt' => 2520, 'type' => 'shelter'],
                    ['name' => 'Shelter 2', 'lat' => -1.7094, 'lng' => 101.2678, 'alt' => 3045, 'type' => 'water_source'],
                    ['name' => 'Shelter 3', 'lat' => -1.7056, 'lng' => 101.2669, 'alt' => 3306, 'type' => 'shelter'],
                    ['name' => 'Tugu Yudha', 'lat' => -1.7011, 'lng' => 101.2655, 'alt' => 3690, 'type' => 'pos'],
                    ['name' => 'Puncak Indrapura', 'lat' => -1.6967, 'lng' => 101.2642, 'alt' => 3805, 'type' => 'peak'],
                ]
            ],
            // 2. RINJANI (ID 2) - Jalur Sembalun
            [
                'jalur_id' => 2,
                'name' => 'Jalur Sembalun',
                'coords' => [
                    [116.5298, -8.3582], // Gate Sembalun
                    [116.5123, -8.3654], // Pos 1
                    [116.4955, -8.3742], // Pos 2
                    [116.4789, -8.3891], // Pos 3
                    [116.4567, -8.3912], // Plawangan Sembalun
                    [116.4589, -8.4111], // Puncak Rinjani
                ],
                'checkpoints' => [
                    ['name' => 'Gate Sembalun', 'lat' => -8.3582, 'lng' => 116.5298, 'alt' => 1156, 'type' => 'gate'],
                    ['name' => 'Pos 1 Pemantauan', 'lat' => -8.3654, 'lng' => 116.5123, 'alt' => 1300, 'type' => 'pos'],
                    ['name' => 'Pos 2 Tengengean', 'lat' => -8.3742, 'lng' => 116.4955, 'alt' => 1500, 'type' => 'pos'],
                    ['name' => 'Pos 3 Pada Balong (Air)', 'lat' => -8.3891, 'lng' => 116.4789, 'alt' => 1800, 'type' => 'water_source'],
                    ['name' => 'Plawangan Sembalun', 'lat' => -8.3912, 'lng' => 116.4567, 'alt' => 2639, 'type' => 'shelter'],
                    ['name' => 'Puncak Rinjani', 'lat' => -8.4111, 'lng' => 116.4589, 'alt' => 3726, 'type' => 'peak'],
                ]
            ],
            // 3. SEMERU (ID 20) - Ranu Pani
            [
                'jalur_id' => 13,
                'name' => 'Jalur Ranu Pani',
                'coords' => [
                    [112.9461, -8.0135], // Ranu Pani
                    [112.9244, -8.0567], // Ranu Kumbolo
                    [112.9344, -8.0789], // Kalimati
                    [112.9233, -8.1078], // Mahameru
                ],
                'checkpoints' => [
                    ['name' => 'Ranu Pani', 'lat' => -8.0135, 'lng' => 112.9461, 'alt' => 2100, 'type' => 'gate'],
                    ['name' => 'Ranu Kumbolo (Air)', 'lat' => -8.0567, 'lng' => 112.9244, 'alt' => 2400, 'type' => 'water_source'],
                    ['name' => 'Kalimati', 'lat' => -8.0789, 'lng' => 112.9344, 'alt' => 2700, 'type' => 'shelter'],
                    ['name' => 'Puncak Mahameru', 'lat' => -8.1078, 'lng' => 112.9233, 'alt' => 3676, 'type' => 'peak'],
                ]
            ],
            // 4. MERBABU (ID 35) - Selo
            [
                'jalur_id' => 50,
                'name' => 'Jalur Selo',
                'coords' => [
                    [110.4132, -7.5021], // Basecamp Selo
                    [110.4244, -7.4891], // Pos 1
                    [110.4355, -7.4767], // Sabana 1
                    [110.4435, -7.4589], // Puncak Kenteng Songo
                ],
                'checkpoints' => [
                    ['name' => 'Basecamp Selo', 'lat' => -7.5021, 'lng' => 110.4132, 'alt' => 1600, 'type' => 'gate'],
                    ['name' => 'Pos 1 (Simpang Macan)', 'lat' => -7.4891, 'lng' => 110.4244, 'alt' => 1900, 'type' => 'pos'],
                    ['name' => 'Sabana 1', 'lat' => -7.4767, 'lng' => 110.4355, 'alt' => 2800, 'type' => 'pos'],
                    ['name' => 'Puncak Kenteng Songo', 'lat' => -7.4589, 'lng' => 110.4435, 'alt' => 3142, 'type' => 'peak'],
                ]
            ]
        ];

        foreach ($data as $entry) {
            $geoJson = json_encode([
                "type" => "Feature",
                "properties" => ["name" => $entry['name']],
                "geometry" => [
                    "type" => "LineString",
                    "coordinates" => $entry['coords']
                ]
            ]);

            DB::table('jalurs')->where('id', $entry['jalur_id'])->update(['path_json' => $geoJson]);

            foreach ($entry['checkpoints'] as $cp) {
                DB::table('checkpoints')->updateOrInsert(
                    ['jalur_id' => $entry['jalur_id'], 'nama_checkpoint' => $cp['name']],
                    [
                        'latitude' => $cp['lat'],
                        'longitude' => $cp['lng'],
                        'altitude' => $cp['alt'],
                        'type' => $cp['type'],
                        'description' => "Titik penting pendakian",
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
