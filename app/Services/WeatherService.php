<?php

namespace App\Services;

use App\Models\GunungModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    /**
     * Get real-time weather for a specific mountain
     */
    public function getWeatherForMountain($mountainId)
    {
        try {
            $gunung = GunungModel::find($mountainId);
            if (!$gunung) return null;

            $bmkgAreaId = $gunung->bmkg_id ?? '501233'; // Default fallback
            
            $cacheKey = 'bmkg_weather_json_' . $bmkgAreaId;
            $bmkgJson = Cache::remember($cacheKey, 3600, function () use ($bmkgAreaId) {
                $response = Http::timeout(10)->get("https://ibnux.github.io/BMKG-importer/cuaca/{$bmkgAreaId}.json");
                return ($response->successful() && is_array($response->json())) ? $response->json() : null;
            });

            if (!$bmkgJson) return $this->getFallbackWeather($gunung);

            // Find closest forecast
            $currentWeatherInfo = null;
            $currentTime = time();
            $closestTimeDiff = PHP_INT_MAX;

            foreach ($bmkgJson as $forecast) {
                $forecastTime = strtotime($forecast['jamCuaca']);
                $diff = abs($currentTime - $forecastTime);
                if ($diff < $closestTimeDiff) {
                    $closestTimeDiff = $diff;
                    $currentWeatherInfo = $forecast;
                }
            }

            if (!$currentWeatherInfo) return $this->getFallbackWeather($gunung);

            $code = (int) $currentWeatherInfo['kodeCuaca'];
            $temp = (float) $currentWeatherInfo['tempC'];
            $mapped = $this->mapBmkgCode($code);

            return [
                'temp' => $temp,
                'status' => $mapped['label'],
                'severity' => $this->calculateSeverity($code, 10), // Assuming default wind 10 for severity
                'is_warning' => in_array($code, [95, 97]),
                'icon' => $mapped['icon'],
                'source' => 'BMKG'
            ];

        } catch (\Exception $e) {
            Log::error("WeatherService Error: " . $e->getMessage());
            return $this->getFallbackWeather($gunung ?? null);
        }
    }

    /**
     * Get system-wide weather severity (e.g. for global analytics)
     */
    public function getGlobalWeatherSeverity()
    {
        // For simplicity: Get highest severity mountain that has active hikers
        // In a real app, this might be a more complex aggregation
        $activeMountains = \App\Models\SignalPoint::where('created_at', '>=', now()->subHours(12))
            ->distinct('gunung_id')
            ->pluck('gunung_id');

        if ($activeMountains->isEmpty()) return 10; // 10% default low

        $maxSeverity = 0;
        foreach ($activeMountains as $id) {
            $weather = $this->getWeatherForMountain($id);
            if ($weather) $maxSeverity = max($maxSeverity, $weather['severity']);
        }

        return max(15, $maxSeverity); // Min 15% for visual appeal
    }

    private function calculateSeverity($code, $wind)
    {
        // 0-100 severity scale
        $severity = 10;
        if (in_array($code, [95, 97])) $severity = 90; // Thunderstorm
        elseif (in_array($code, [63, 81])) $severity = 70; // Heavy Rain
        elseif (in_array($code, [61, 80])) $severity = 40; // Rain
        elseif ($code > 5) $severity = 25; // Cloudy/Fog

        if ($wind > 40) $severity = max($severity, 85);
        elseif ($wind > 20) $severity = max($severity, 50);

        return $severity;
    }

    private function getFallbackWeather($gunung)
    {
        // Try Open-Meteo fallback
        try {
            $lat = $gunung->latitude ?? -6.1751;
            $lon = $gunung->longitude ?? 106.8272;

            $response = Http::get("https://api.open-meteo.com/v1/forecast", [
                'latitude' => $lat,
                'longitude' => $lon,
                'current_weather' => true
            ]);

            if ($response->successful()) {
                $weather = $response->json()['current_weather'];
                return [
                    'temp' => $weather['temperature'],
                    'status' => 'Data Satelit',
                    'severity' => ($weather['weathercode'] >= 80) ? 80 : 20,
                    'is_warning' => ($weather['weathercode'] >= 80),
                    'icon' => 'cloudy',
                    'source' => 'Satellite Fallback'
                ];
            }
        } catch (\Exception $e) {}
        
        return [
            'temp' => 20,
            'status' => 'Optimal',
            'severity' => 20,
            'is_warning' => false,
            'icon' => 'sunny',
            'source' => 'Estimate'
        ];
    }

    private function mapBmkgCode($code)
    {
        switch ($code) {
            case 0: return ['label' => 'Cerah', 'icon' => 'sunny'];
            case 1:
            case 2: return ['label' => 'Cerah Berawan', 'icon' => 'cloudy'];
            case 3:
            case 4: return ['label' => 'Berawan Tebal', 'icon' => 'cloudy'];
            case 60:
            case 80: return ['label' => 'Hujan Ringan', 'icon' => 'rain'];
            case 61:
            case 63: return ['label' => 'Hujan Lebat', 'icon' => 'heavy_rain'];
            case 95:
            case 97: return ['label' => 'Badai Petir', 'icon' => 'thunderstorm'];
            default: return ['label' => 'Berawan', 'icon' => 'cloudy'];
        }
    }
}
