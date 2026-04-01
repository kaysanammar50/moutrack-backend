<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GunungModel;

class GunungCoordinateSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'Semeru', 'lat' => -8.107, 'lng' => 112.922],
            ['nama' => 'Rinjani', 'lat' => -8.411, 'lng' => 116.457],
            ['nama' => 'Kerinci', 'lat' => -1.697, 'lng' => 101.264],
            ['nama' => 'Gede Pangrango', 'lat' => -6.786, 'lng' => 106.985],
            ['nama' => 'Merapi', 'lat' => -7.540, 'lng' => 110.446],
            ['nama' => 'Singgalang', 'lat' => -0.389, 'lng' => 100.340],
            ['nama' => 'Marapi', 'lat' => -0.381, 'lng' => 100.473],
            ['nama' => 'Latimojong', 'lat' => -3.425, 'lng' => 120.024],
            ['nama' => 'Slamet', 'lat' => -7.242, 'lng' => 109.208],
            ['nama' => 'Lawu', 'lat' => -7.625, 'lng' => 111.196],
            ['nama' => 'Merbabu', 'lat' => -7.452, 'lng' => 110.442],
            ['nama' => 'Sindoro', 'lat' => -7.301, 'lng' => 110.001],
            ['nama' => 'Sumbing', 'lat' => -7.384, 'lng' => 110.070],
            ['nama' => 'Prau', 'lat' => -7.186, 'lng' => 109.923],
            ['nama' => 'Raung', 'lat' => -8.125, 'lng' => 114.042],
            ['nama' => 'Arjuno Welirang', 'lat' => -7.765, 'lng' => 112.585],
            ['nama' => 'Penanggungan', 'lat' => -7.611, 'lng' => 112.620],
            ['nama' => 'Bromo', 'lat' => -7.942, 'lng' => 112.953],
            ['nama' => 'Argopuro', 'lat' => -7.962, 'lng' => 113.568],
        ];

        foreach ($data as $item) {
            $gunung = GunungModel::where('nama_gunung', 'like', '%' . $item['nama'] . '%')->first();
            if ($gunung) {
                $gunung->update([
                    'latitude' => $item['lat'],
                    'longitude' => $item['lng']
                ]);
            }
        }
    }
}
