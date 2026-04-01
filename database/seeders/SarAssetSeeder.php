<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SarAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $gunungs = \App\Models\GunungModel::take(2)->get();
        if ($gunungs->isEmpty()) return;

        foreach ($gunungs as $gunung) {
            \App\Models\SarAsset::create([
                'gunung_id' => $gunung->id,
                'name' => 'Drone DJI Matrice 300',
                'type' => 'Drone',
                'quantity' => 1,
                'status' => 'ready',
                'description' => 'Drone industrial dengan thermal camera untuk pencarian malam.'
            ]);

            \App\Models\SarAsset::create([
                'gunung_id' => $gunung->id,
                'name' => 'Tandu Basket (Rescue)',
                'type' => 'Stretcher',
                'quantity' => 2,
                'status' => 'ready',
                'description' => 'Tandu khusus medan terjal.'
            ]);

            \App\Models\SarAsset::create([
                'gunung_id' => $gunung->id,
                'name' => 'Tabung Oksigen Portabel',
                'type' => 'Medical',
                'quantity' => 5,
                'status' => 'ready',
                'description' => 'Stok oksigen darurat untuk sesak napas.'
            ]);
        }
    }
}
