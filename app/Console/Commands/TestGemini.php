<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GeminiService;

class TestGemini extends Command
{
    protected $signature = 'mountrack:test-gemini';
    protected $description = 'Test Gemini AI connection with dummy telemetry';

    public function handle(GeminiService $gemini)
    {
        $this->info('🧪 Memulai Tes Koneksi Gemini AI...');

        $dummyTelemetry = [
            'hiker_name' => 'Pendaki Tes',
            'hiking_level' => 'Beginner',
            'mountain' => 'Gunung Kerinci',
            'current_altitude' => 3200,
            'battery_level' => 12,
            'status' => 'Active',
            'weather' => 'Hujan Deras & Angin Kencang'
        ];

        $this->comment('Mengirim data simulasi: Baterai 12% + Ketinggian 3200m + Cuaca Buruk...');
        
        $result = $gemini->analyzeRisk($dummyTelemetry);

        if ($result) {
            $this->info('✅ KONEKSI BERHASIL!');
            $this->line('---------------------------------------');
            $this->warn('Respon AI (Kognitif):');
            $this->line('Level: ' . ($result['level'] ?? 'N/A'));
            $this->line('Bahaya: ' . ($result['type'] ?? 'N/A'));
            $this->line('Alasan: ' . ($result['message'] ?? 'N/A'));
            $this->line('Saran: ' . ($result['action'] ?? 'N/A'));
            $this->line('---------------------------------------');
        } else {
            $this->error('❌ KONEKSI GAGAL! Periksa GEMINI_API_KEY di file .env');
        }
    }
}
