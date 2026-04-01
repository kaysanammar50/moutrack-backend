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
        $this->model = config('services.groq.model', 'llama-3.1-70b-versatile');
    }

    /**
     * Analyze telemetry data and return safety assessment in JSON format
     */
    public function analyzeRisk($telemetryData)
    {
        if (!$this->apiKey) {
            Log::warning('Groq API Key is missing. Skipping AI analysis.');
            return null;
        }

        $prompt = "Sebagai AI ahli keselamatan gunung, analisa data telemetri pendaki berikut untuk mendeteksi resiko.
        Gunakan BAHASA INDONESIA yang profesional dan mudah dimengerti.
        Berikan respon HANYA dalam format JSON (tanpa markdown code block) dengan key: 'level' (low, medium, high), 'type' (nama bahaya singkat), 'message' (penalaran detail), 'action' (saran tindakan spesifik).
        
        Telemetri: " . json_encode($telemetryData);

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json'
            ])->post($this->endpoint, [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Kamu adalah AI ahli keselamatan pendakian gunung. Respon HANYA dalam format JSON murni tanpa markdown.'
                    ],
                    [
                        'role' => 'user', 
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.3,
                'max_tokens' => 500,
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
}
