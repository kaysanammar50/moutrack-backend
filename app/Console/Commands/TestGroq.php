<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GroqService;

class TestGroq extends Command
{
    protected $signature = 'mountrack:test-groq';
    protected $description = 'Test Groq AI connection with dummy telemetry';

    public function handle(GroqService $groq)
    {
        $this->info('🧪 Memulai Tes Koneksi Groq AI (LLaMA 3.1 70B)...');
        
        $dummyTelemetry = [
            'hiker_name' => 'Test User',
            'mountain' => 'Gunung Semeru',
            'current_altitude' => 3200,
            'battery_level' => 12,
            'status' => 'active',
            'hiking_level' => 'Beginner',
            'weather' => 'Badai'
        ];

        $this->info('Mengirim data simulasi: Baterai 12% + Ketinggian 3200m + Cuaca Buruk...');
        
        $result = $groq->analyzeRisk($dummyTelemetry);

        if ($result) {
            $this->newLine();
            $this->info('✅ KONEKSI BERHASIL! Response dari Groq AI:');
            $this->newLine();
            $this->table(
                ['Field', 'Value'],
                collect($result)->map(fn($v, $k) => [$k, is_array($v) ? json_encode($v) : $v])->toArray()
            );
        } else {
            $this->error('❌ KONEKSI GAGAL! Periksa GROQ_API_KEY di file .env');
            $this->info('📋 Dapatkan API key gratis di: https://console.groq.com');
        }
    }
}
