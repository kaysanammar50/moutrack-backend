<?php

namespace App\Services;

use App\Models\SignalPoint;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * AI Risk Analyzer Service
 * Analyzes hiker behavior patterns and environmental conditions
 * to predict and prevent accidents before they happen.
 */
class RiskAnalyzer
{
    protected $gemini;
    protected $groq;

    public function __construct(GeminiService $gemini, GroqService $groq)
    {
        $this->gemini = $gemini;
        $this->groq = $groq;
    }

    /**
     * Analyze all active hikers and return risk assessments
     */
    public function analyzeAllActiveHikers()
    {
        // 1. Ambil user dari titik sinyal terbaru (24 jam)
        $activeFromSignals = SignalPoint::select('user_id')
            ->where('created_at', '>=', Carbon::now()->subHours(24))
            ->distinct()
            ->pluck('user_id');

        // 2. Ambil user dari SOS Alert yang masih aktif
        $activeFromSos = \App\Models\SosAlert::select('user_id')
            ->whereIn('status', ['pending', 'responding'])
            ->distinct()
            ->pluck('user_id');

        // Gabungkan dan hilangkan duplikat
        $activeHikers = $activeFromSignals->merge($activeFromSos)->unique();

        $risks = [];
        foreach ($activeHikers as $userId) {
            $hikerRisks = $this->analyzeHiker($userId);
            if (!empty($hikerRisks)) {
                $risks[$userId] = $hikerRisks;
            }
        }

        return $risks;
    }

    /**
     * Analyze individual hiker for various risk factors using AI first
     */
    public function analyzeHiker($userId)
    {
        $signals = SignalPoint::where('user_id', $userId)
            ->with('user', 'gunung')
            ->latest()
            ->take(20)
            ->get();

        if ($signals->isEmpty()) {
            return [];
        }

        $latest = $signals->first();
        $risks = [];

        // --- 1. COGNITIVE AI ANALYSIS (GEMINI) ---
        // Kita kirimkan konteks lengkap ke Gemini untuk dianalisa secara holistik
        $telemetryContext = [
            'hiker_name' => $latest->user->name ?? 'Unknown',
            'hiking_level' => $latest->user->hiking_level ?? 'Beginner',
            'mountain' => $latest->gunung->nama_gunung ?? 'Unknown',
            'current_altitude' => $latest->altitude,
            'battery_level' => $latest->battery_level,
            'status' => $latest->status,
            'last_20_signals' => $signals->map(function($s) {
                return [
                    'lat' => $s->latitude,
                    'lng' => $s->longitude,
                    'alt' => $s->altitude,
                    'time' => $s->created_at->toDateTimeString()
                ];
            })
        ];

        // Try Gemini first, fallback to Groq if failed
        $aiRisk = $this->gemini->analyzeRisk($telemetryContext);
        
        // Fallback to Groq if Gemini fails (quota exceeded, etc.)
        if (!$aiRisk) {
            $aiRisk = $this->groq->analyzeRisk($telemetryContext);
        }
        
        if ($aiRisk && isset($aiRisk['level']) && $aiRisk['level'] !== 'low') {
            // Tambahkan flag bahwa ini hasil AI
            $aiRisk['is_ai'] = true;
            $aiRisk['priority'] = ($aiRisk['level'] === 'high') ? 1 : 2;
            $risks[] = $aiRisk;
            
            // Jika AI mendeteksi resiko tinggi, kita mungkin tidak perlu cek rule manual 
            // kecuali untuk hal-hal kritis seperti SOS yang sudah pasti.
            if ($aiRisk['level'] === 'high') {
                // Pastikan SOS tetap terdeteksi secara deterministik
                if ($sosTableRisk = $this->detectSosAlertTable($userId)) {
                    $risks[] = $sosTableRisk;
                }
                return $risks;
            }
        }

        // --- 2. DETERMINISTIC FALLBACK RULES ---
        // Tetap jalankan aturan manual jika AI tidak mendeteksi atau sebagai verifikasi tambahan
        
        // SOS Status Trigger (Sangat Kritis, tidak boleh terlewat)
        if ($sosTableRisk = $this->detectSosAlertTable($userId)) {
            $risks[] = $sosTableRisk;
        }

        if ($sosRisk = $this->detectSosStatus($signals)) {
            $risks[] = $sosRisk;
        }

        // Hanya jalankan aturan lain jika belum ada resiko dari AI (untuk efisiensi laporan)
        if (empty($risks)) {
            // Fatigue Detection
            if ($fatigueRisk = $this->detectFatigue($signals)) {
                $risks[] = $fatigueRisk;
            }

            // Altitude Sickness Risk
            if ($altitudeRisk = $this->detectAltitudeSickness($signals)) {
                $risks[] = $altitudeRisk;
            }

            // Battery Low Risk
            if ($batteryRisk = $this->detectLowBattery($signals)) {
                $risks[] = $batteryRisk;
            }

            // Lost Signal Detection
            if ($lostRisk = $this->detectLostSignal($signals)) {
                $risks[] = $lostRisk;
            }

            // Hazard Zone Proximity Detection (Phase 11)
            if ($hazardRisk = $this->detectHazardZoneProximity($signals)) {
                $risks[] = $hazardRisk;
            }
        }

        return $risks;
    }

    /**
     * Detect SOS from dedicated SosAlert table (not just telemetry status)
     */
    private function detectSosAlertTable($userId)
    {
        $activeSos = \App\Models\SosAlert::where('user_id', $userId)
            ->whereIn('status', ['pending', 'responding'])
            ->latest()
            ->first();

        if ($activeSos) {
            return [
                'type' => 'SINYAL SOS AKTIF',
                'level' => 'high',
                'message' => "SOS terdeteksi via sistem pelaporan: \"{$activeSos->message}\"",
                'action' => 'PRIORITAS UTAMA: Kirim Bantuan!',
                'priority' => 1
            ];
        }
        return null;
    }

    /**
     * Detect if hiker is stationary (possible exhaustion/injury)
     */
    private function detectFatigue($signals)
    {
        if ($signals->count() < 3) return null;

        $latest = $signals->first();
        $threshold = 15; // minutes

        // Check if position hasn't changed significantly
        $stationaryCount = 0;
        $previousLat = $latest->latitude;
        $previousLng = $latest->longitude;

        foreach ($signals->take(5) as $signal) {
            $distance = $this->calculateDistance(
                $previousLat, $previousLng,
                $signal->latitude, $signal->longitude
            );

            // If moved less than 10 meters
            if ($distance < 0.01) {
                $stationaryCount++;
            }

            $previousLat = $signal->latitude;
            $previousLng = $signal->longitude;
        }

        // If stationary for 4 out of 5 recent signals
        if ($stationaryCount >= 4) {
            $timeDiff = Carbon::parse($signals->first()->created_at)
                ->diffInMinutes(Carbon::parse($signals->skip(4)->first()->created_at));

            if ($timeDiff >= $threshold) {
                return [
                    'type' => 'Kelelahan Berat',
                    'level' => 'high',
                    'message' => "Pendaki tidak bergerak selama {$timeDiff} menit. Kemungkinan kelelahan atau cedera.",
                    'action' => 'Segera hubungi atau kirim tim pengecek',
                    'priority' => 1
                ];
            }
        }

        return null;
    }

    /**
     * Detect rapid altitude gain (altitude sickness risk)
     */
    private function detectAltitudeSickness($signals)
    {
        if ($signals->count() < 5) return null;

        $latest = $signals->first();
        $oneHourAgo = $signals->where('created_at', '<=', Carbon::now()->subHour())->first();

        if (!$oneHourAgo || !$latest->altitude || !$oneHourAgo->altitude) {
            return null;
        }

        $altitudeGain = $latest->altitude - $oneHourAgo->altitude;
        $threshold = 500; // meters per hour

        if ($altitudeGain > $threshold) {
            return [
                'type' => 'Resiko AMS',
                'level' => 'medium',
                'message' => "Kenaikan ketinggian drastis: {$altitudeGain}m dalam 1 jam. Resiko penyakit ketinggian.",
                'action' => 'Kirim peringatan: "Kurangi kecepatan, aklimatisasi"',
                'priority' => 2
            ];
        }

        return null;
    }

    /**
     * Detect if hiker is off the official trail
     */
    private function detectOffTrail($signals)
    {
        return null;
    }

    /**
     * Detect nightfall risk (hiker still far from checkpoint)
     */
    private function detectNightfallRisk($signals)
    {
        return null;
    }

    /**
     * Detect low battery risk
     */
    private function detectLowBattery($signals)
    {
        $latest = $signals->first();
        
        if (isset($latest->battery_level) && $latest->battery_level < 20) {
            return [
                'type' => 'Baterai Lemah',
                'level' => 'medium',
                'message' => "Baterai pendaki tersisa {$latest->battery_level}%. Resiko putus kontak.",
                'action' => 'Peringatkan pendaki untuk hemat baterai',
                'priority' => 3
            ];
        }

        return null;
    }

    /**
     * Calculate distance between two GPS coordinates (in km)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;

        return $distance;
    }

    /**
     * Detect if hiker has triggered an SOS signal
     */
    private function detectSosStatus($signals)
    {
        $latest = $signals->first();
        
        if (isset($latest->status) && strtoupper($latest->status) === 'SOS') {
            return [
                'type' => 'DARURAT SOS',
                'level' => 'high',
                'message' => "Sinyal SOS terdeteksi! Pendaki meminta bantuan darurat segera.",
                'action' => 'KERAHKAN TIM SAR SEGERA',
                'priority' => 1
            ];
        }

        return null;
    }

    /**
     * Detect if signal has been lost for too long (Phase 3 PSAR)
     */
    private function detectLostSignal($signals)
    {
        $latest = $signals->first();
        $lastSeen = Carbon::parse($latest->active_at ?? $latest->created_at);
        $diffMinutes = $lastSeen->diffInMinutes(Carbon::now());
        
        // Threshold: 2 minutes for realistic real-time feel, but ignore if lost for > 60 mins (stale data)
        if ($diffMinutes >= 2 && $diffMinutes < 60) {
            // PSAR Logic: Calculate Probability Area (Phase 5)
            // Base speed: 60m/minute (0.06 km/min)
            $baseSpeed = 0.06;
            $level = strtolower($latest->user->hiking_level ?? 'beginner');
            
            $speedMultiplier = 1.0;
            if ($level === 'expert' || $level === 'pro') $speedMultiplier = 1.3;
            if ($level === 'beginner') $speedMultiplier = 0.7;
            
            $radiusKm = $diffMinutes * ($baseSpeed * $speedMultiplier);

            return [
                'type' => 'SINYAL HILANG',
                'level' => 'high',
                'message' => "Sinyal terputus selama {$diffMinutes} menit. Probabilitas area pencarian meluas hingga " . round($radiusKm * 1000) . " meter.",
                'action' => 'Aktifkan prosedur PSAR (Predictive Search & Rescue)',
                'priority' => 1,
                'minutes_lost' => $diffMinutes,
                'probability_radius_km' => round($radiusKm, 3)
            ];
        }
        
        return null;
    }

    /**
     * Detect if hiker is within a Hazard Zone (Geofencing)
     */
    private function detectHazardZoneProximity($signals)
    {
        $latest = $signals->first();
        if (!$latest || !$latest->gunung_id) return null;

        $zones = \App\Models\HazardZone::where('gunung_id', $latest->gunung_id)
            ->where('is_active', true)
            ->get();

        foreach ($zones as $zone) {
            $distanceKm = $this->calculateDistance(
                $latest->latitude, $latest->longitude,
                $zone->latitude, $zone->longitude
            );

            $distanceMeters = $distanceKm * 1000;

            if ($distanceMeters <= $zone->radius_meter) {
                $level = $zone->type === 'forbidden' ? 'high' : 'medium';
                $prefix = $zone->type === 'forbidden' ? '[DILARANG] ' : '[BAHAYA] ';
                
                return [
                    'type' => 'AREA BERBAHAYA',
                    'level' => $level,
                    'message' => "{$prefix}Pendaki berada di dalam zona \"{$zone->name}\" (Jarak: " . round($distanceMeters) . "m).",
                    'action' => $zone->type === 'forbidden' ? 'EVAKUASI SEGERA: Area terlarang!' : 'Peringatkan pendaki untuk menjauh.',
                    'priority' => $zone->type === 'forbidden' ? 1 : 2,
                    'zone_id' => $zone->id
                ];
            }
        }

        return null;
    }

    /**
     * Get risk level color for UI
     */
    public function getRiskColor($level)
    {
        return match($level) {
            'high' => '#ef4444',
            'medium' => '#f59e0b',
            'low' => '#10b981',
            default => '#6b7280'
        };
    }

    /**
     * Get risk level icon
     */
    public function getRiskIcon($type)
    {
        return match($type) {
            'sos' => 'fa-life-ring',
            'fatigue' => 'fa-bed',
            'altitude_sickness' => 'fa-mountain',
            'off_trail' => 'fa-route',
            'nightfall' => 'fa-moon',
            'low_battery' => 'fa-battery-quarter',
            default => 'fa-exclamation-triangle'
        };
    }
}
