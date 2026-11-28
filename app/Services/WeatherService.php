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
     * Priority: Open-Meteo (lat/lng akurat) -> BMKG (hanya jika bmkg_id terisi) -> Estimate
     */
    public function getWeatherForMountain($mountainId)
    {
        try {
            $gunung = GunungModel::find($mountainId);
            if (!$gunung) return null;

            // PRIMARY: Open-Meteo — selalu akurat karena pakai lat/lng gunung
            $openMeteo = $this->fetchOpenMeteo($gunung->latitude, $gunung->longitude);
            if ($openMeteo) {
                return $openMeteo;
            }

            // FALLBACK: BMKG ibnux — hanya jika gunung punya bmkg_id terisi
            if (!empty($gunung->bmkg_id)) {
                $bmkg = $this->fetchBmkg($gunung->bmkg_id);
                if ($bmkg) {
                    return $bmkg;
                }
            }

            // ULTIMATE FALLBACK: Estimate
            return [
                'temp' => 20,
                'status' => 'Optimal',
                'severity' => 20,
                'is_warning' => false,
                'icon' => 'sunny',
                'source' => 'Estimate'
            ];

        } catch (\Exception $e) {
            Log::error("WeatherService Error: " . $e->getMessage());
            return $this->getFallbackWeather($gunung ?? null);
        }
    }

    private function fetchOpenMeteo($lat, $lon)
    {
        if (!$lat || !$lon) return null;
        try {
            $response = Http::timeout(8)->get("https://api.open-meteo.com/v1/forecast", [
                'latitude' => $lat,
                'longitude' => $lon,
                'current_weather' => true
            ]);
            if ($response->successful()) {
                $weather = $response->json()['current_weather'] ?? null;
                if (!$weather) return null;
                $code = $weather['weathercode'] ?? 0;
                return [
                    'temp' => $weather['temperature'],
                    'status' => $this->wmoLabel($code),
                    'severity' => ($code >= 80) ? 80 : 20,
                    'is_warning' => ($code >= 80),
                    'icon' => $this->wmoIcon($code),
                    'source' => 'Open-Meteo'
                ];
            }
        } catch (\Exception $e) {
            Log::warning("Open-Meteo fetch failed: " . $e->getMessage());
        }
        return null;
    }

    private function fetchBmkg($bmkgAreaId)
    {
        try {
            $cacheKey = 'bmkg_weather_json_' . $bmkgAreaId;
            $bmkgJson = Cache::remember($cacheKey, 3600, function () use ($bmkgAreaId) {
                $response = Http::timeout(10)->get("https://ibnux.github.io/BMKG-importer/cuaca/{$bmkgAreaId}.json");
                return ($response->successful() && is_array($response->json())) ? $response->json() : null;
            });
            if (!$bmkgJson) return null;

            $currentTime = time();
            $closest = null;
            $closestDiff = PHP_INT_MAX;
            foreach ($bmkgJson as $f) {
                $t = strtotime($f['jamCuaca'] ?? '');
                if (!$t) continue;
                $d = abs($currentTime - $t);
                if ($d < $closestDiff) { $closestDiff = $d; $closest = $f; }
            }
            if (!$closest) return null;

            $code = (int) ($closest['kodeCuaca'] ?? 0);
            $mapped = $this->mapBmkgCode($code);
            return [
                'temp' => (float) ($closest['tempC'] ?? 20),
                'status' => $mapped['label'],
                'severity' => $this->calculateSeverity($code, 10),
                'is_warning' => in_array($code, [95, 97]),
                'icon' => $mapped['icon'],
                'source' => 'BMKG'
            ];
        } catch (\Exception $e) {
            Log::warning("BMKG fetch failed: " . $e->getMessage());
        }
        return null;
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

    private function wmoLabel($code): string
    {
        return match ((int) $code) {
            0 => 'Cerah',
            1, 2, 3 => 'Berawan',
            45, 48 => 'Kabut',
            51, 53, 55 => 'Gerimis',
            61, 63, 65 => 'Hujan',
            71, 73, 75 => 'Salju',
            80, 81, 82 => 'Hujan Lebat',
            95, 96, 99 => 'Badai Guntur',
            default => 'Bervariasi',
        };
    }

    private function wmoIcon($code): string
    {
        return match ((int) $code) {
            0 => 'sunny',
            1, 2, 3 => 'cloudy',
            45, 48 => 'fog',
            51, 53, 55 => 'drizzle',
            61, 63, 65 => 'rain',
            71, 73, 75 => 'snow',
            80, 81, 82 => 'heavy_rain',
            95, 96, 99 => 'thunderstorm',
            default => 'unknown',
        };
    }
}
