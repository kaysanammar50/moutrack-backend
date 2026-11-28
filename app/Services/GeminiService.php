<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected $apiKey;
    protected $model;
    protected $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        // Default to 1.5-flash as it is faster and cheaper for telemetry analysis
        // User explicitly asked for 2.0 or 1.5 Pro, let's use 1.5-pro for high quality reasoning
        $this->model = config('services.gemini.model', 'gemini-1.5-pro');
    }

    /**
     * Analyze telemetry data and return safety assessment in JSON format
     */
    public function analyzeRisk($telemetryData)
    {
        if (!$this->apiKey) {
            Log::warning('Gemini API Key is missing. Menggunakan Mock AI untuk keperluan Expo/Demo.');
            return $this->getMockResponse($telemetryData);
        }

        $hikerName   = $telemetryData['hiker_name'] ?? 'Pendaki';
        $hikingLevel = $telemetryData['hiking_level'] ?? 'Beginner';
        $mountain    = $telemetryData['mountain'] ?? 'Gunung';
        $altitude    = $telemetryData['current_altitude'] ?? 'tidak diketahui';
        $battery     = $telemetryData['battery_level'] ?? 'tidak diketahui';
        $status      = $telemetryData['status'] ?? 'active';
        $signals     = $telemetryData['last_20_signals'] ?? [];
        $signalCount = count($signals);

        // Calculate movement speed from signals
        $speedDesc = 'tidak cukup data';
        $altGain   = 0;
        if ($signalCount >= 2) {
            $newest = reset($signals);
            $oldest = end($signals);
            $altGain = ($newest['alt'] ?? 0) - ($oldest['alt'] ?? 0);
            $speedDesc = $altGain > 0 ? "naik {$altGain}m" : ($altGain < 0 ? "turun " . abs($altGain) . "m" : 'stagnan');
        }

        $prompt = "Kamu adalah sistem AI Keselamatan Pendakian Gunung profesional untuk aplikasi Mountrack Indonesia."
            . " Analisis data telemetri berikut dan berikan SATU penilaian risiko PALING KRITIS.\n\n"
            . "DATA PENDAKI:\n"
            . "- Nama: {$hikerName} (Level: {$hikingLevel})\n"
            . "- Gunung: {$mountain}\n"
            . "- Altitude saat ini: {$altitude} mdpl\n"
            . "- Baterai HP: {$battery}%\n"
            . "- Status sistem: {$status}\n"
            . "- Total sinyal GPS tersedia: {$signalCount} titik\n"
            . "- Pergerakan altitude dari sinyal awal ke terakhir: {$speedDesc}\n\n"
            . "PANDUAN LEVEL RISIKO (pilih SATU yang paling relevan):\n"
            . "- 'high': Darurat atau ancaman jiwa (SOS aktif, sinyal hilang lama, kelelahan/stagnan di non-puncak, area terlarang, baterai <10%)\n"
            . "- 'medium': Perlu perhatian (baterai 10-25%, naik altitude >400m terlalu cepat, mendekati zona bahaya)\n"
            . "- 'low': Kondisi normal, tidak ada risiko signifikan saat ini\n\n"
            . "WAJIB RESPONS: Format JSON murni TANPA markdown, TANPA ``` blok.\n"
            . "Gunakan BAHASA INDONESIA yang profesional dan padat.\n"
            . "Format: {\"level\": \"high|medium|low\", \"type\": \"Nama Risiko Singkat\", \"message\": \"Analisis 1-2 kalimat berdasarkan data di atas\", \"action\": \"Instruksi tindakan konkret\"}";

        try {
            $response = Http::timeout(15)->post("{$this->endpoint}/{$this->model}:generateContent?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'response_mime_type' => 'application/json',
                    'temperature' => 0.1,
                    'maxOutputTokens' => 300,
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $content = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if ($content) {
                    // Strip any accidental markdown if model ignores instruction
                    $content = preg_replace('/^```json\s*/i', '', trim($content));
                    $content = preg_replace('/```$/', '', trim($content));
                    $decoded = json_decode($content, true);
                    if (is_array($decoded) && isset($decoded['level'])) {
                        return $decoded;
                    }
                }
            }

            Log::error('Gemini API Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Gemini Connection Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Analyze images for environmental hazards
     */
    public function analyzeVision($imagePath, $context = "")
    {
        if (!$this->apiKey) return null;

        $imageData = base64_encode(file_get_contents($imagePath));
        $mimeType = mime_content_type($imagePath);

        $prompt = "Analyze this image from a hiker. Identify any safety hazards, terrain quality, or weather warning signs.
        Context: {$context}
        Respond in JSON with: 'hazards_detected' (boolean), 'description', 'risk_level'.";

        try {
            $response = Http::post("{$this->endpoint}/{$this->model}:generateContent?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => $imageData
                                ]
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'response_mime_type' => 'application/json',
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $content = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;
                return $content ? json_decode($content, true) : null;
            }
        } catch (\Exception $e) {
            Log::error('Gemini Vision Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * MOCK AI RESPONSE UNTUK EXPO/DEMO 
     * Mensimulasikan hasil pemikiran AI secara offline jika API Key tidak ada.
     */
    private function getMockResponse($telemetryData)
    {
        $battery  = $telemetryData['battery_level'] ?? 100;
        $status   = strtolower($telemetryData['status'] ?? 'active');
        $name     = $telemetryData['hiker_name'] ?? 'Pendaki';
        $mountain = $telemetryData['mountain'] ?? 'gunung';
        $altitude = $telemetryData['current_altitude'] ?? 0;

        if ($status === 'sos') {
            return [
                'level'   => 'high',
                'type'    => 'Darurat SOS Aktif',
                'message' => "{$name} telah menekan tombol SOS di {$mountain} (altitude {$altitude} mdpl). Perlu respons SAR segera.",
                'action'  => 'PRIORITAS UTAMA: Kirim tim SAR ke koordinat terakhir pendaki sekarang.'
            ];
        }

        if ($battery <= 10) {
            return [
                'level'   => 'high',
                'type'    => 'Baterai Kritis',
                'message' => "Baterai {$name} tersisa {$battery}%. Kontak GPS akan terputus dalam waktu singkat.",
                'action'  => 'Hubungi pendaki segera dan instruksikan mode pesawat untuk menghemat daya.'
            ];
        }

        if (isset($telemetryData['last_20_signals']) && count($telemetryData['last_20_signals']) >= 5) {
            $signals = $telemetryData['last_20_signals'];
            $oldest  = end($signals);
            $newest  = reset($signals);

            $altDiff = ($newest['alt'] ?? 0) - ($oldest['alt'] ?? 0);
            $latDiff = abs(($newest['lat'] ?? 0) - ($oldest['lat'] ?? 0));
            $lngDiff = abs(($newest['lng'] ?? 0) - ($oldest['lng'] ?? 0));

            if ($altDiff > 400) {
                return [
                    'level'   => 'medium',
                    'type'    => 'Risiko AMS (Hipoksia)',
                    'message' => "{$name} mendaki terlalu cepat ({$altDiff}m kenaikan terdeteksi). Risiko altitude sickness tinggi.",
                    'action'  => 'Kirim peringatan: "Berhenti mendaki dan aklimatisasi selama minimal 30 menit."'
                ];
            }

            if ($latDiff < 0.0001 && $lngDiff < 0.0001) {
                return [
                    'level'   => 'high',
                    'type'    => 'Anomali: Posisi Stagnan',
                    'message' => "{$name} tidak bergerak sejak " . count($signals) . " sinyal berturut-turut. Kemungkinan kelelahan ekstrim atau cedera.",
                    'action'  => 'Kirim notifikasi pengecekan segera ke ranger terdekat.'
                ];
            }

            if ($battery <= 25) {
                return [
                    'level'   => 'medium',
                    'type'    => 'Baterai Hampir Habis',
                    'message' => "Baterai {$name} di {$mountain} tersisa {$battery}%. Risiko kehilangan tracking GPS segera.",
                    'action'  => 'Peringatkan pendaki untuk aktifkan power-saving mode.'
                ];
            }
        }

        return [
            'level'   => 'low',
            'type'    => 'Kondisi Normal',
            'message' => "Tidak ada anomali terdeteksi pada {$name} di {$mountain} (altitude: {$altitude} mdpl). Parameter dalam batas aman.",
            'action'  => 'Tidak ada tindakan diperlukan. Pantau secara berkala.'
        ];
    }
}
