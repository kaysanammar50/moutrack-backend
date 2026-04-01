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
            Log::warning('Gemini API Key is missing. Skipping AI analysis.');
            return null;
        }

        $prompt = "Sebagai AI ahli keselamatan gunung, analisa data telemetri pendaki berikut untuk mendeteksi resiko.
        Gunakan BAHASA INDONESIA yang profesional dan mudah dimengerti.
        Berikan respon HANYA dalam format JSON dengan key: 'level' (low, medium, high), 'type' (nama bahaya singkat), 'message' (penalaran detail), 'action' (saran tindakan spesifik).
        
        Telemetri: " . json_encode($telemetryData);

        try {
            $response = Http::post("{$this->endpoint}/{$this->model}:generateContent?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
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
}
