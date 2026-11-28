<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Groq AI Service - FREE Alternative to Gemini
 * Uses LLaMA models with blazing fast inference
 * 
 * Get API key at: https://console.groq.com
 */
class GroqService
{
    protected $apiKey;
    protected $model;
    protected $endpoint = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.groq.key');
        $this->model = config('services.groq.model', 'llama-3.3-70b-versatile');
    }

    /**
     * Analyze telemetry data and return safety assessment in JSON format
     */
    public function analyzeRisk($telemetryData)
    {
        if (!$this->apiKey) {
            Log::warning('Groq API Key is missing. Menggunakan Mock AI untuk keperluan Expo/Demo.');
            return $this->getMockResponse($telemetryData);
        }

        $batteryLevel = $telemetryData['battery_level'] ?? 'tidak diketahui';
        $altitude     = $telemetryData['current_altitude'] ?? 'tidak diketahui';
        $hikingLevel  = $telemetryData['hiking_level'] ?? 'Beginner';
        $hikerName    = $telemetryData['hiker_name'] ?? 'Pendaki';
        $mountain     = $telemetryData['mountain'] ?? 'Gunung';
        $status       = $telemetryData['status'] ?? 'active';
        $signals      = $telemetryData['last_20_signals'] ?? [];
        $weather      = $telemetryData['weather'] ?? 'tidak diketahui';
        $temp         = $telemetryData['temperature'] ?? 'tidak diketahui';
        $difficulty   = $telemetryData['trail_difficulty'] ?? 'Medium';
        $currentTime  = $telemetryData['time'] ?? now()->format('H:i');
        $nearCheckpoint = $telemetryData['near_checkpoint'] ?? null;

        $signalCount = count($signals);

        // ================================================================
        // MOVEMENT METRICS — Debounced (Anti GPS-Bounce)
        // ================================================================
        $speedDesc    = 'tidak cukup data';
        $stagnantDesc = '';
        $fallDesc     = '';

        if ($signalCount >= 2) {
            $newest  = reset($signals);
            $oldest  = end($signals);
            $altGain = ($newest['alt'] ?? 0) - ($oldest['alt'] ?? 0);

            if ($altGain > 0) {
                $speedDesc = "naik {$altGain}m sejak sinyal pertama";
            } elseif ($altGain < 0) {
                $speedDesc = "turun " . abs($altGain) . "m sejak sinyal pertama";
            } else {
                $speedDesc = 'tidak ada perubahan altitude (stagnan)';
            }

            // ----------------------------------------------------------
            // FIX 1: DEBOUNCED FALL DETECTION
            // Hanya vonis JATUH jika penurunan >15m terjadi pada
            // MINIMAL 3 sinyal BERTURUT-TURUT (bukan hanya 2 sinyal).
            // Ini mencegah false alarm akibat GPS bounce / sinyal lemah.
            // ----------------------------------------------------------
            if ($signalCount >= 4) {
                $consecutiveDrops = 0;
                $maxConsecutive   = 0;
                $totalDrop        = 0;

                for ($i = 0; $i < $signalCount - 1; $i++) {
                    $dropDelta = ($signals[$i + 1]['alt'] ?? 0) - ($signals[$i]['alt'] ?? 0);
                    if ($dropDelta < -15) { // Tiap sinyal turun >15m
                        $consecutiveDrops++;
                        $totalDrop += abs($dropDelta);
                        $maxConsecutive = max($maxConsecutive, $consecutiveDrops);
                    } else {
                        $consecutiveDrops = 0; // Reset jika ada sinyal normal
                    }
                }

                // Vonis JATUH hanya jika 3+ sinyal berturut-turut menunjukkan penurunan
                if ($maxConsecutive >= 3 && $totalDrop >= 50) {
                    $fallDesc = "[VERIFIED DROP] Penurunan ketinggian {$totalDrop}m terdeteksi pada "
                        . "{$maxConsecutive} sinyal GPS berturut-turut. "
                        . "Probabilitas terjatuh/terperosok TINGGI. Bukan noise GPS.";
                }
            }

            // ----------------------------------------------------------
            // FIX 2: DEBOUNCED STAGNANCY DETECTION
            // Hitung berapa sinyal berturut-turut yang TIDAK bergerak,
            // bukan hanya membandingkan sinyal pertama vs terakhir.
            // ----------------------------------------------------------
            $stagnantCount  = 0;
            $maxStagnant    = 0;

            for ($i = 0; $i < $signalCount - 1; $i++) {
                $dLat = abs(($signals[$i + 1]['lat'] ?? 0) - ($signals[$i]['lat'] ?? 0));
                $dLng = abs(($signals[$i + 1]['lng'] ?? 0) - ($signals[$i]['lng'] ?? 0));
                if ($dLat < 0.00005 && $dLng < 0.00005) { // ~5 meter threshold
                    $stagnantCount++;
                    $maxStagnant = max($maxStagnant, $stagnantCount);
                } else {
                    $stagnantCount = 0;
                }
            }

            // Stagnant alert hanya jika diam di minimal 5 sinyal berturut-turut
            if ($maxStagnant >= 5) {
                $stagnantDesc = "PENTING: Posisi GPS tidak berubah pada {$maxStagnant} sinyal berturut-turut. "
                    . "Kemungkinan pendaki berhenti total (bukan noise GPS).";
            }
        }

        $prompt = "
        You are an elite Search and Rescue (SAR) AI expert at Mountrack Command Center.
        Analyze the following hiker telemetry and environment data:
        - Hiker: {$hikerName} ({$hikingLevel} level)
        - Mountain: {$mountain} (Difficulty: {$difficulty})
        - Current: {$altitude}m alt, {$batteryLevel}% battery, status: {$status}
        - Environment: {$weather}, {$temp}°C
        - Time: {$currentTime}
        - Proximity: " . ($nearCheckpoint ?? 'Moving between checkpoints') . "
        - History (Last 20): " . json_encode($signals) . "

        Detect potential risks before they press SOS.
        Return ONLY a JSON object with:
        {
          \"level\": \"high\" | \"medium\" | \"low\",
          \"type\": \"PREDICTIVE RISK\",
          \"message\": \"Short professional explanation of the anomaly detected (max 15 words).\",
          \"action\": \"Tactical SAR advice for the Admin (max 10 words).\",
          \"risk_score\": 0-100
        }
        Be extremely precise. Look for: stagnancy in dangerous areas, rapid battery drop, nightfall risk for beginners, or erratic movement.
        ";


        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json'
            ])->post($this->endpoint, [
                'model' => $this->model,
                'messages' => [
                    [
                        'role'    => 'system',
                        'content' => 'Kamu adalah sistem AI keselamatan pendakian gunung Mountrack. Selalu respons HANYA dengan JSON murni valid tanpa markdown code block, tanpa penjelasan tambahan di luar JSON.'
                    ],
                    [
                        'role'    => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature'     => 0.1,
                'max_tokens'      => 300,
                'response_format' => ['type' => 'json_object']
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $content = $result['choices'][0]['message']['content'] ?? null;
                return $content ? json_decode($content, true) : null;
            }

            Log::error('Groq API Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Groq Connection Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * MOCK AI RESPONSE UNTUK EXPO/DEMO 
     * Mensimulasikan hasil pemikiran LLaMA/Gemini secara offline jika API Key tidak ada.
     */
    private function getMockResponse($telemetryData)
    {
        $battery = $telemetryData['battery_level'] ?? 100;
        $status  = strtolower($telemetryData['status'] ?? 'active');
        $name    = $telemetryData['hiker_name'] ?? 'Pendaki';
        $mountain = $telemetryData['mountain'] ?? 'gunung';
        $altitude = $telemetryData['current_altitude'] ?? 0;

        if ($status === 'sos') {
            return [
                'level'   => 'high',
                'type'    => 'Darurat SOS Aktif',
                'message' => "{$name} telah menekan tombol SOS di {$mountain} (altitude {$altitude} mdpl). Sistem membutuhkan respons SAR segera.",
                'action'  => 'PRIORITAS UTAMA: Kirim tim SAR ke koordinat terakhir pendaki sekarang.'
            ];
        }

        if ($battery <= 10) {
            return [
                'level'   => 'high',
                'type'    => 'Baterai Kritis',
                'message' => "Baterai {$name} tersisa {$battery}%. AI memprediksi kontak terputus dalam <10 menit jika tidak diisi.",
                'action'  => 'Hubungi pendaki segera dan instruksikan mode pesawat untuk hemat daya.'
            ];
        }

        if (isset($telemetryData['last_20_signals']) && count($telemetryData['last_20_signals']) >= 5) {
            $signals = $telemetryData['last_20_signals'];
            $oldest  = end($signals);
            $newest  = reset($signals);

            $altDiff  = ($newest['alt'] ?? 0) - ($oldest['alt'] ?? 0);
            $latDiff  = abs(($newest['lat'] ?? 0) - ($oldest['lat'] ?? 0));
            $lngDiff  = abs(($newest['lng'] ?? 0) - ($oldest['lng'] ?? 0));

            if ($altDiff > 400) {
                return [
                    'level'   => 'medium',
                    'type'    => 'Risiko AMS (Hipoksia)',
                    'message' => "{$name} mendaki terlalu cepat ({$altDiff}m kenaikan terdeteksi). Risiko altitude sickness (AMS) sangat tinggi bagi level {" . ($telemetryData['hiking_level'] ?? 'Beginner') . "}.",
                    'action'  => 'Kirim peringatan ke aplikasi: "Segera hentikan pendakian dan aklimatisasi selama 30 menit."\''
                ];
            }

            if ($latDiff < 0.0001 && $lngDiff < 0.0001) {
                return [
                    'level'   => 'high',
                    'type'    => 'Anomali: Posisi Stagnan',
                    'message' => "AI mendeteksi {$name} tidak bergerak dari titik yang sama sejak " . count($signals) . " sinyal berturut-turut. Kemungkinan kelelahan ekstrim atau cedera.",
                    'action'  => 'Kirim notifikasi pengecekan. Koordinasikan dengan ranger atau tim terdekat.'
                ];
            }

            if ($battery <= 25) {
                return [
                    'level'   => 'medium',
                    'type'    => 'Baterai Hampir Habis',
                    'message' => "Baterai {$name} di {$mountain} tersisa {$battery}%. Risiko kehilangan tracking GPS dalam waktu dekat.",
                    'action'  => 'Peringatkan pendaki untuk aktifkan power-saving mode di aplikasi Mountrack.'
                ];
            }
        }

        // Default: kondisi normal — selalu kembalikan low risk (bukan null) untuk expo reliability
        return [
            'level'   => 'low',
            'type'    => 'Kondisi Normal',
            'message' => "AI tidak mendeteksi anomali pada data telemetri {$name} di {$mountain} (altitude: {$altitude} mdpl). Semua parameter dalam batas aman.",
            'action'  => 'Tidak ada tindakan diperlukan. Pantau sinyal secara berkala.'
        ];
    }
}
