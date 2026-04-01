<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SignalPoint;
use App\Models\SarAsset;
use App\Models\DutyLog;
use App\Models\User;
use App\Models\GunungModel;
use App\Models\JalurModel;

class LiveMonitoringDemoSeeder extends Seeder
{
    public function run()
    {
        $gunungs = GunungModel::all();
        $users = User::where('role', 'user')->take(6)->get();
        $officer = User::whereIn('role', ['officer', 'sar', 'admin'])->first();

        foreach ($gunungs as $gunung) {
            // ============================================
            // 1. SEED SIGNAL POINTS (Live Hikers)
            // ============================================
            $jalur = JalurModel::where('gunung_id', $gunung->id)->first();
            
            // Generate valid random coordinates around typical Indonesian mountains (-7.0 to -8.0 lat, 107 to 114 lng)
            // Or just hardcode some small offset from a central point for simplicity
            $baseLat = -7.5; 
            $baseLng = 110.4;
            // If the mountain provides location info, we could use it, but no lat/lng columns exist directly in GunungModel usually
            
            $demoHikers = [
                ['lat' => $baseLat + (rand(-100, 100) / 10000), 'lng' => $baseLng + (rand(-100, 100) / 10000), 'alt' => rand(1500, 3000), 'status' => 'active', 'battery' => rand(40, 100)],
                ['lat' => $baseLat + (rand(-100, 100) / 10000), 'lng' => $baseLng + (rand(-100, 100) / 10000), 'alt' => rand(1500, 3000), 'status' => 'active', 'battery' => rand(20, 80)],
                ['lat' => $baseLat + (rand(-100, 100) / 10000), 'lng' => $baseLng + (rand(-100, 100) / 10000), 'alt' => rand(1500, 3000), 'status' => 'rest',   'battery' => rand(10, 50)],
            ];

            // Hapus signal points demo lama untuk gunung ini
            SignalPoint::where('gunung_id', $gunung->id)->delete();
            
            foreach ($demoHikers as $i => $hiker) {
                $user = $users->get($i);
                if (!$user) continue;

                SignalPoint::create([
                    'user_id'         => $user->id_user,
                    'gunung_id'       => $gunung->id,
                    'jalur_id'        => $jalur?->id,
                    'latitude'        => $hiker['lat'],
                    'longitude'       => $hiker['lng'],
                    'altitude'        => $hiker['alt'],
                    'accuracy'        => rand(5, 25),
                    'status'          => $hiker['status'],
                    'battery_level'   => $hiker['battery'],
                    'provider'        => 'gps',
                    'signal_strength' => rand(-80, -50),
                    'created_at'      => now()->subMinutes(rand(1, 45)),
                    'updated_at'      => now()->subMinutes(rand(0, 10)),
                ]);
            }

            // ============================================
            // 2. SEED SAR ASSETS 
            // ============================================
            if (SarAsset::where('gunung_id', $gunung->id)->count() < 3) {
                $assets = [
                    ['name' => 'Drone DJI Matrice 300', 'type' => 'Drone', 'qty' => 1, 'status' => 'ready', 'desc' => 'Drone industrial dengan thermal camera.'],
                    ['name' => 'Tandu Basket Rescue', 'type' => 'Stretcher', 'qty' => 2, 'status' => 'ready', 'desc' => 'Tandu khusus medan terjal gunung.'],
                    ['name' => 'Tabung Oksigen Portabel', 'type' => 'Medical', 'qty' => 5, 'status' => 'ready', 'desc' => 'Stok oksigen darurat.'],
                    ['name' => 'Radio Komunikasi HT', 'type' => 'Communication', 'qty' => 8, 'status' => 'ready', 'desc' => 'Handy talky untuk koordinasi tim SAR.'],
                ];
                
                SarAsset::where('gunung_id', $gunung->id)->delete();
                foreach ($assets as $a) {
                    SarAsset::create([
                        'gunung_id'   => $gunung->id,
                        'name'        => $a['name'],
                        'type'        => $a['type'],
                        'quantity'    => $a['qty'],
                        'status'      => $a['status'],
                        'description' => $a['desc'],
                    ]);
                }
            }

            // ============================================
            // 3. SEED DUTY LOGS 
            // ============================================
            if ($officer && DutyLog::where('gunung_id', $gunung->id)->count() < 2) {
                DutyLog::where('gunung_id', $gunung->id)->delete();
                $shifts = [
                    ['shift' => 'morning', 'notes' => 'Shift pagi berjalan normal. Cuaca cerah, angin lemah. Pendaki terpantau aman.', 'weather' => 'Cerah', 'count' => rand(5, 20)],
                    ['shift' => 'night',   'notes' => 'Shift malam aman. Visibilitas baik. Tim SAR standby di basecamp atas.', 'weather' => 'Berawan', 'count' => rand(2, 10)],
                    ['shift' => 'morning', 'notes' => 'Laporan pagi: Terpantau kabut tipis turun di area pos 3.', 'weather' => 'Kabut', 'count' => rand(5, 15)],
                ];
                
                foreach ($shifts as $s) {
                    DutyLog::create([
                        'user_id'            => $officer->id_user,
                        'gunung_id'          => $gunung->id,
                        'shift_type'         => $s['shift'],
                        'notes'              => $s['notes'],
                        'weather_status'     => $s['weather'],
                        'hiker_count_active' => $s['count'],
                        'handover_to_user_id' => null,
                        'created_at'         => now()->subHours(rand(1, 72)),
                        'updated_at'         => now()->subHours(rand(0, 5)),
                    ]);
                }
            }
        }
        
        echo "✅ Data demo (Hikers, SAR Assets, Logs) berhasil disumbangkan ke SEMUA gunung!\n";
    }
}
