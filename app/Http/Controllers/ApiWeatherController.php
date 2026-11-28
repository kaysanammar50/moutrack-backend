<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiWeatherController extends Controller
{
    /**
     * Get real-time weather for a specific mountain
     *
     * @param int $id
    /**
     * Get real-time weather from BMKG for a specific mountain
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $gunung = GunungModel::find($id);

            if (!$gunung) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gunung tidak ditemukan'
                ], 404);
            }

            $targetLat = $gunung->latitude;
            $targetLon = $gunung->longitude;

            if (!$targetLat || !$targetLon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data koordinat gunung tidak lengkap'
                ], 400);
            }

            $weatherService = app(\App\Services\WeatherService::class);
            $weather = $weatherService->getWeatherForMountain($id);

            if (!$weather) {
                throw new \Exception('Failed to fetch weather from service');
            }

            // Ambil forecast 3 hari dari Open-Meteo
            $forecast = [];
            try {
                $forecastResponse = Http::get("https://api.open-meteo.com/v1/forecast", [
                    'latitude'     => $targetLat,
                    'longitude'    => $targetLon,
                    'daily'        => 'temperature_2m_max,temperature_2m_min,weathercode',
                    'forecast_days' => 3,
                    'timezone'     => 'auto'
                ]);
                if ($forecastResponse->successful()) {
                    $daily = $forecastResponse->json()['daily'] ?? [];
                    $count = min(3, count($daily['time'] ?? []));
                    for ($i = 0; $i < $count; $i++) {
                        $dayCode   = $daily['weathercode'][$i] ?? 0;
                        $dayStatus = $this->mapWeatherCode($dayCode);
                        $forecast[] = [
                            'date'       => $daily['time'][$i],
                            'temp_min'   => $daily['temperature_2m_min'][$i] ?? 0,
                            'temp_max'   => $daily['temperature_2m_max'][$i] ?? 0,
                            'status'     => $dayStatus['label'],
                            'icon'       => $dayStatus['icon'],
                            'is_warning' => ($dayCode >= 80),
                        ];
                    }
                }
            } catch (\Exception $forecastEx) {
                Log::warning("Forecast fetch failed: " . $forecastEx->getMessage());
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'temp' => $weather['temp'],
                    'windspeed' => 10, // Default for now
                    'status' => $weather['status'],
                    'severity' => $weather['severity'],
                    'is_warning' => $weather['is_warning'],
                    'warning_msg' => $weather['is_warning'] ? 'Cuaca buruk terdeteksi di area sekitar.' : '',
                    'icon' => $weather['icon'],
                    'source' => $weather['source'],
                    'time' => now()->toIso8601String(),
                    'forecast' => $forecast,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error("BMKG WEATHER ERROR: " . $e->getMessage());
            
            // FALLBACK TO PREVIOUS OPEN-METEO LOGIC IF BMKG FAILS (Resilience)
            return $this->fallbackOpenMeteo($id);
        }
    }

    /**
     * Get real-time weather based on coordinates (Universal Tracking)
     */
    public function byLocation(Request $request)
    {
        $lat = $request->lat;
        $lon = $request->lon;

        if (!$lat || !$lon) {
            return response()->json(['success' => false, 'message' => 'Koordinat diperlukan'], 400);
        }

        try {
            // Kita pakai Open-Meteo langsung untuk koordinat bebas agar lebih cepat & global
            $response = Http::get("https://api.open-meteo.com/v1/forecast", [
                'latitude' => $lat,
                'longitude' => $lon,
                'current_weather' => true,
                'timezone' => 'auto'
            ]);

            if ($response->successful()) {
                $weather = $response->json()['current_weather'];
                $status = $this->mapWeatherCode($weather['weathercode']);

                return response()->json([
                    'success' => true,
                    'data' => [
                        'temp' => $weather['temperature'],
                        'windspeed' => $weather['windspeed'],
                        'status' => $status['label'],
                        'icon' => $status['icon'],
                        'code' => $weather['weathercode'],
                        'is_warning' => ($weather['weathercode'] >= 80),
                        'warning_msg' => ($weather['weathercode'] >= 80) ? 'Peringatan: Cuaca buruk di koordinat Anda.' : '',
                        'source' => 'Open-Meteo (Universal)',
                        'time' => $weather['time']
                    ]
                ]);
            }
        } catch (\Exception $e) {
            Log::error("WEATHER BY LOCATION ERROR: " . $e->getMessage());
        }

        return response()->json(['success' => false, 'message' => 'Gagal mengambil cuaca lokasi'], 500);
    }
    
    /**
     * Fallback to Open-Meteo if BMKG is down
     */
    private function fallbackOpenMeteo($id) {
         try {
             $lat = -6.1751;
             $lon = 106.8272;
             
             try {
                 $gunung = GunungModel::find($id);
                 if ($gunung) {
                     $lat = $gunung->latitude ?? $lat;
                     $lon = $gunung->longitude ?? $lon;
                 }
             } catch (\Exception $dbEx) {
                 // DB is down or unreachable, keep defaults
                 Log::warning("Gunung DB unreachable for fallback: " . $dbEx->getMessage());
             }

             $response = Http::get("https://api.open-meteo.com/v1/forecast", [
                 'latitude' => $lat,
                 'longitude' => $lon,
                 'current_weather' => true,
                 'daily' => 'temperature_2m_max,temperature_2m_min,weathercode',
                 'forecast_days' => 3,
                 'timezone' => 'auto'
             ]);

             if ($response->successful()) {
                 $data = $response->json();
                 $weather = $data['current_weather'];
                 $status = $this->mapWeatherCode($weather['weathercode']);

                 // Parse forecast 3 hari
                 $forecast = [];
                 if (isset($data['daily'])) {
                     $daily = $data['daily'];
                     $count = min(3, count($daily['time'] ?? []));
                     for ($i = 0; $i < $count; $i++) {
                         $dayCode = $daily['weathercode'][$i] ?? 0;
                         $dayStatus = $this->mapWeatherCode($dayCode);
                         $forecast[] = [
                             'date'       => $daily['time'][$i],
                             'temp_min'   => $daily['temperature_2m_min'][$i] ?? 0,
                             'temp_max'   => $daily['temperature_2m_max'][$i] ?? 0,
                             'status'     => $dayStatus['label'],
                             'icon'       => $dayStatus['icon'],
                             'is_warning' => ($dayCode >= 80),
                         ];
                     }
                 }

                 return response()->json([
                     'success' => true,
                     'data' => [
                         'temp' => $weather['temperature'],
                         'windspeed' => $weather['windspeed'],
                         'status' => $status['label'],
                         'icon' => $status['icon'],
                         'code' => $weather['weathercode'],
                         'bmkg_code' => 0,
                         'is_warning' => ($weather['weathercode'] >= 80),
                         'warning_msg' => ($weather['weathercode'] >= 80) ? 'Cuaca buruk terdeteksi (Fallback Data).' : '',
                         'time' => $weather['time'],
                         'forecast' => $forecast,
                     ]
                 ]);
             }
         } catch (\Exception $e) {
             Log::error("OPEN-METEO FALLBACK ERROR: " . $e->getMessage());
         }
         
         return response()->json(['success' => false, 'message' => 'API Cuaca Gagal'], 500);
    }

    /**
     * Map BMKG Codes to readable strings, icons, and WMO equivalents
     */
    private function mapBmkgCode($code)
    {
        // Reference: https://data.bmkg.go.id/prakiraan-cuaca/
        // 0: Cerah / Clear Skies
        // 1: Cerah Berawan / Partly Cloudy
        // 2: Cerah Berawan / Partly Cloudy
        // 3: Berawan / Mostly Cloudy
        // 4: Berawan Tebal / Overcast
        // 5: Udara Kabur / Haze
        // 10: Asap / Smoke
        // 45: Kabut / Fog
        // 60: Hujan Ringan / Light Rain
        // 61: Hujan Sedang / Rain
        // 63: Hujan Lebat / Heavy Rain
        // 80: Hujan Lokal / Isolated Shower
        // 95: Hujan Petir / Severe Thunderstorm
        // 97: Hujan Petir / Severe Thunderstorm
        
        $wmoFallback = 0;
        switch ($code) {
            case 0: return ['label' => 'Cerah', 'icon' => 'sunny', 'wmo_equivalent' => 0];
            case 1:
            case 2: return ['label' => 'Cerah Berawan', 'icon' => 'cloudy', 'wmo_equivalent' => 2];
            case 3:
            case 4: return ['label' => 'Berawan Tebal', 'icon' => 'cloudy', 'wmo_equivalent' => 3];
            case 5:
            case 10: return ['label' => 'Berkabut Asap', 'icon' => 'fog', 'wmo_equivalent' => 45];
            case 45: return ['label' => 'Kabut', 'icon' => 'fog', 'wmo_equivalent' => 48];
            case 60: return ['label' => 'Hujan Ringan', 'icon' => 'drizzle', 'wmo_equivalent' => 51];
            case 61: return ['label' => 'Hujan Sedang', 'icon' => 'rain', 'wmo_equivalent' => 61];
            case 63: return ['label' => 'Hujan Lebat', 'icon' => 'heavy_rain', 'wmo_equivalent' => 81];
            case 80: return ['label' => 'Hujan Lokal', 'icon' => 'rain', 'wmo_equivalent' => 61];
            case 95:
            case 97: return ['label' => 'Badai Petir', 'icon' => 'thunderstorm', 'wmo_equivalent' => 95];
            default: return ['label' => 'Bervariasi', 'icon' => 'unknown', 'wmo_equivalent' => 0];
        }
    }

    /**
     * Map WMO Weather Codes to readable strings and icons (for Open-Meteo Fallback)
     */
    private function mapWeatherCode($code)
    {
        switch ($code) {
            case 0: return ['label' => 'Cerah', 'icon' => 'sunny'];
            case 1:
            case 2:
            case 3: return ['label' => 'Berawan', 'icon' => 'cloudy'];
            case 45:
            case 48: return ['label' => 'Kabut', 'icon' => 'fog'];
            case 51:
            case 53:
            case 55: return ['label' => 'Gerimis', 'icon' => 'drizzle'];
            case 61:
            case 63:
            case 65: return ['label' => 'Hujan', 'icon' => 'rain'];
            case 71:
            case 73:
            case 75: return ['label' => 'Salju', 'icon' => 'snow'];
            case 80:
            case 81:
            case 82: return ['label' => 'Hujan Lebat', 'icon' => 'heavy_rain'];
            case 95:
            case 96:
            case 99: return ['label' => 'Badai Guntur', 'icon' => 'thunderstorm'];
            default: return ['label' => 'Bervariasi', 'icon' => 'unknown'];
        }
    }
}
