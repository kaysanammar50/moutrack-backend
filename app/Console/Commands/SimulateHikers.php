<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\GunungModel;
use App\Models\SignalPoint;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SimulateHikers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'simulation:run {gunung_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Simulate live hiker movement for exhibition demo';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info("🚀 Starting Mountrack Live Simulation...");
        
        // 1. Select Mountain (Default: Rinjani or First Available)
        $gunungId = $this->argument('gunung_id');
        if (!$gunungId) {
            $gunung = GunungModel::first(); // Usually Rinjani from seed
            if (!$gunung) {
                $this->error("No mountains found!");
                return 1;
            }
            $gunungId = $gunung->id;
        } else {
            $gunung = GunungModel::find($gunungId);
        }

        $this->info("🏔️  Target: {$gunung->nama_gunung} (ID: {$gunungId})");
        $this->info("📍 Base Camp: {$gunung->latitude}, {$gunung->longitude}");

        // 2. Select Demo Users (Hikers) except Admin/SAR
        $hikers = User::where('role', 'user')->limit(5)->get();
        if ($hikers->isEmpty()) {
            $this->error("No demo hikers found. Run seeder first.");
            return 1;
        }

        $this->info("👥 Controlling " . $hikers->count() . " hikers...");

        // 3. Define a simple route path (Curve relative to mountain center)
        // We will oscillate them around the mountain coordinates
        $centerLat = $gunung->latitude;
        $centerLng = $gunung->longitude;

        while (true) {
            $this->info("\n📡 Broadcasting signals at " . Carbon::now()->toTimeString());

            foreach ($hikers as $index => $hiker) {
                // Generate slightly different movement patterns for each hiker
                // Use sine/cosine to create circular/curved paths
                $time = time() / 10; // Time factor
                
                // Offset calculation (Orbiting the mountain)
                $radius = 0.005 + ($index * 0.002); // Different distances
                $speed = 1 + ($index * 0.5); 
                
                $latOffset = $radius * cos(($time * $speed) + $index);
                $lngOffset = $radius * sin(($time * $speed) + $index);

                $newLat = $centerLat + $latOffset;
                $newLng = $centerLng + $lngOffset;

                // Random Altitude logic
                $altitude = $gunung->tinggi_mdpl - rand(100, 500);

                // Insert or Update Signal
                // Ideally we insert new points for history, but for live map we just need latest.
                // Dashboard queries `SignalPoint::where...` usually latest.
                // Let's insert a NEW point to simulate tracking history.
                
                SignalPoint::create([
                    'user_id' => $hiker->id_user,
                    'gunung_id' => $gunung->id,
                    'latitude' => $newLat,
                    'longitude' => $newLng,
                    'altitude' => $altitude,
                    'accuracy' => rand(5, 15),
                    'status' => 'active',
                    'battery_level' => rand(20, 90),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);

                $this->line("   ➡ {$hiker->username} moved to [{$newLat}, {$newLng}]");
            }

            $this->info("⏳ Waiting 3 seconds...");
            sleep(3);
        }

        return 0;
    }
}
