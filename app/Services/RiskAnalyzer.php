<?php

namespace App\Services;

use App\Models\SignalPoint;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * AI Risk Analyzer Service
 * Analyzes hiker behavior patterns and environmental conditions
 * to predict and prevent accidents before they happen.
 */
/**
 * ======================================================================================
 * AI RISK ANALYZER: Automated Safety Monitoring
 * Workflow:
 * 1. Analisis tren pergerakan pendaki (Signal Points).
 * 2. Deteksi Fatigue (diam lama), Off-track (keluar jalur), dan Nightfall risk.
 * 3. Logika Cerdas: Mengabaikan alert stagnansi saat jam tidur (21:00-04:00) di area Pos.
 * ======================================================================================
 */
class RiskAnalyzer
{
    protected $gemini;
    protected $groq;
    protected $weather;
    protected int $cacheSeconds = 60;

    public function __construct(GeminiService $gemini, GroqService $groq, WeatherService $weather)
    {
        $this->gemini = $gemini;
        $this->groq = $groq;
        $this->weather = $weather;
    }

    public function isAiEnabled(): bool
    {
        return (bool) config('services.gemini.key') || (bool) config('services.groq.key');
    }

    public function aiProvider(): string
    {
        if (config('services.gemini.key')) return 'gemini';
        if (config('services.groq.key')) return 'groq';
        return 'none';
    }

    /**
     * Analyze all active hikers and return risk assessments
     */
    public function analyzeAllActiveHikers()
    {
        // 1. Ambil user dari titik sinyal TERBARU (subquery), bukan JOIN semua sinyal.
        //    Dengan subquery, jika sinyal terakhir user adalah FINISHED/ARRIVED/CHECKOUT,
        //    maka user TIDAK akan dianggap aktif — hemat panggilan AI API (Gemini/Groq).
        $latestSignalSub = SignalPoint::selectRaw('user_id, MAX(id) as max_id')
            ->where('created_at', '>=', Carbon::now()->subHours(1))
            ->groupBy('user_id');

        $activeFromSignals = SignalPoint::select('signal_points.user_id')
            ->joinSub($latestSignalSub, 'latest', function ($join) {
                $join->on('signal_points.id', '=', 'latest.max_id');
            })
            ->join('hiker_manifests', 'signal_points.user_id', '=', 'hiker_manifests.user_id')
            ->whereIn('hiker_manifests.status', ['hiking', 'overdue'])
            ->whereNotIn('signal_points.status', ['FINISHED', 'ARRIVED', 'CHECKOUT'])
            ->distinct()
            ->pluck('user_id');

        // 2. Ambil user dari SOS Alert yang masih aktif (Status SOS pasti prioritas)
        $activeFromSos = \App\Models\SosAlert::select('user_id')
            ->whereIn('status', ['pending', 'responding'])
            ->distinct()
            ->pluck('user_id');

        // Gabungkan dan hilangkan duplikat
        $activeHikers = $activeFromSignals->merge($activeFromSos)->unique();

        $risks = [];
        foreach ($activeHikers as $userId) {
            try {
                $hikerRisks = $this->analyzeHiker($userId);
                if (!empty($hikerRisks)) {
                    $risks[$userId] = $hikerRisks;
                }
            } catch (\Exception $e) {
                Log::warning("analyzeAllActiveHikers: user #{$userId} skipped — {$e->getMessage()}");
                continue; // Satu user error jangan sampai ngeblokir yang lain
            }
        }

        return $risks;
    }

    /**
     * Analyze individual hiker for various risk factors using AI first
     */
    public function analyzeHiker($userId)
    {
        try {
            $signals = SignalPoint::where('user_id', $userId)
                ->with('user', 'gunung')
                ->latest()
                ->take(20)
                ->get();

            if ($signals->isEmpty()) {
                return [];
            }

            $risks = [];
            $latest = $signals->first();
            $cacheKey = "risk:hiker:" . (string) $userId . ":" . (string) $latest->id;
            $cached = Cache::get($cacheKey);
            if (is_array($cached)) {
                return $cached;
            }

            // --- 0. PRE-FILTER: Ignore Finished or Arrived Users ---
            if (isset($latest->status) && in_array(strtoupper($latest->status), ['FINISHED', 'ARRIVED', 'CHECKOUT'])) {
                return [];
            }
        } catch (\Exception $e) {
            Log::error("analyzeHiker({$userId}) pre-flight error: {$e->getMessage()}");
            return [];
        }

        // --- 1. COGNITIVE AI ANALYSIS (GEMINI/GROQ) ---
        // Kita kirimkan konteks lengkap ke AI untuk dianalisa secara holistik
        $mountainId = $latest->gunung_id;
        $weatherData = $this->weather->getWeatherForMountain($mountainId);
        $jalur = \App\Models\JalurModel::with('checkpoints')->find($latest->jalur_id);

        // 🛡️ ENHANCED HEURISTIC LAYER (PROACTIVE SAFETY)
        $heuristicRisks = [];
        $heuristicScore = 0;

        // A. Volcano Status Check (MAGMA INDONESIA Integration)
        $volcano = \App\Models\GunungModel::find($mountainId);
        if ($volcano && $volcano->is_active_volcano && $volcano->volcanic_activity_level !== 'level_1_normal') {
            $heuristicRisks[] = [
                'type' => 'VOLCANIC_ACTIVITY',
                'level' => 'critical',
                'msg' => "Gunung berstatus: {$volcano->volcanic_activity_level}. Segera instruksikan evakuasi!"
            ];
            $heuristicScore += 50;
        }

        // B. Severe Weather Check (BMKG Integration)
        if (isset($weatherData['weather_code']) && in_array($weatherData['weather_code'], [95, 96, 99])) {
            $heuristicRisks[] = [
                'type' => 'SEVERE_WEATHER',
                'level' => 'critical',
                'msg' => "Badai petir terdeteksi di lokasi pendaki ({$weatherData['status']}). Jalur berisiko tinggi."
            ];
            $heuristicScore += 40;
        }

        // C. Movement Stagnancy (Fatigue Detection)
        if ($latest->created_at->diffInMinutes(now()) > 60) {
            $isAtPos = \App\Models\CheckpointModel::where('gunung_id', $mountainId)
                ->where('type', 'pos')
                ->whereRaw("ST_Distance_Sphere(point(longitude, latitude), point(?, ?)) < 100", [$latest->longitude, $latest->latitude])
                ->exists();

            $isSleepingTime = (now()->hour >= 21 || now()->hour <= 4);

            if (!$isAtPos && !$isSleepingTime) {
                $heuristicRisks[] = [
                    'type' => 'STAGNANT_MOVEMENT',
                    'level' => 'warning',
                    'msg' => "Pendaki tidak bergerak selama > 1 jam di luar area POS."
                ];
                $heuristicScore += 20;
            }
        }

        // Calculate proximity to nearest checkpoint to reduce false positives for stagnancy
        $nearestCheckpoint = null;
        $minDist = 999999;
        if ($jalur && $jalur->checkpoints) {
            foreach ($jalur->checkpoints as $cp) {
                $dist = $this->calculateDistance(
                    $latest->latitude, $latest->longitude,
                    $cp->latitude, $cp->longitude
                );
                if ($dist < $minDist) {
                    $minDist = $dist;
                    $nearestCheckpoint = $cp->nama_checkpoint;
                }
            }
        }

        // Null safety untuk relasi yang mungkin null (user/gunung/jalur dihapus)
        $hikerName = optional($latest->user)->name ?? 'Unknown';
        $hikingLevel = optional($latest->user)->hiking_level ?? 'Beginner';
        $mountainName = optional($latest->gunung)->nama_gunung ?? 'Unknown';
        $trailDifficulty = optional($jalur)->tingkat_kesulitan ?? 'Medium';

        $telemetryContext = [
            'hiker_name' => $hikerName,
            'hiking_level' => $hikingLevel,
            'mountain' => $mountainName,
            'current_altitude' => $latest->altitude,
            'battery_level' => $latest->battery_level,
            'status' => $latest->status,
            'trail_difficulty' => $trailDifficulty,
            'weather' => $weatherData['status'] ?? 'Unknown',
            'temperature' => $weatherData['temp'] ?? 'Unknown',
            'volcano_status' => $volcano->volcanic_activity_level ?? 'Normal', // Added for AI Context
            'heuristic_risks' => $heuristicRisks, // Feed heuristics to AI
            'time' => now()->format('H:i'),
            'near_checkpoint' => ($minDist < 0.05) ? $nearestCheckpoint : null,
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

        // ✅ ENHANCED: Add COORDINATION advice from AI
        if ($aiRisk && isset($aiRisk['level']) && $aiRisk['level'] !== 'low') {
            // Auto-Log High Risk to SafetyAuditLog
            if ($aiRisk['score'] >= 70 || $heuristicScore >= 50) {
                \App\Models\SafetyAuditLog::create([
                    'user_id' => $userId,
                    'gunung_id' => $mountainId,
                    'action' => 'AI_RISK_ALERT',
                    'description' => "Critical Risk detected for {$hikerName} at {$mountainName}. AI Score: {$aiRisk['score']}. Heuristic: {$heuristicScore}. Reasons: " . ($aiRisk['reason'] ?? 'Multiple factors'),
                    'metadata' => json_encode(['ai' => $aiRisk, 'heuristic' => $heuristicRisks])
                ]);

                // 🔔 NEW: Auto-generate Safety News for this mountain
                // This ensures all hikers on the same mountain see the warning
                $lastAlert = \App\Models\NotifikasiModel::where('gunung_id', $mountainId)
                    ->where('type', 'safety_alert')
                    ->where('created_at', '>', now()->subHours(2))
                    ->first();

                if (!$lastAlert) {
                    \App\Models\NotifikasiModel::create([
                        'judul' => "🆘 PERINGATAN KEAMANAN: " . strtoupper($mountainName),
                        'isi' => "Sistem AI kami mendeteksi risiko tinggi di area {$mountainName} karena " . ($aiRisk['reason'] ?? 'cuaca/aktivitas alam') . ". Harap tetap waspada dan cari perlindungan jika perlu.",
                        'type' => 'safety_alert',
                        'gunung_id' => $mountainId
                    ]);
                }
            }

            $aiRisk['is_ai'] = true;
            $aiRisk['analysis_time'] = now()->format('H:i:s');

            // Generate tactical advice if not present
            if (!isset($aiRisk['action'])) {
                $aiRisk['action'] = ($aiRisk['level'] === 'high')
                    ? '⚠️ TINDAKAN SAR: Kirim notifikasi pengecekan segera ke ranger terdekat.'
                    : 'ℹ️ MONITORING: Pantau pergerakan 15 menit ke depan.';
            }

            $risks[] = $aiRisk;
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
            // Fatigue Detection (with checkpoint/safe-zone awareness)
            if ($fatigueRisk = $this->detectFatigue($signals, $jalur)) {
                $risks[] = $fatigueRisk;
            }

            // Off-Trail Detection
            if ($offTrailRisk = $this->detectOffTrail($signals)) {
                $risks[] = $offTrailRisk;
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

            // Nightfall Risk
            if ($nightfallRisk = $this->detectNightfallRisk($signals, $jalur)) {
                $risks[] = $nightfallRisk;
            }

            // Hazard Zone Proximity Detection (Phase 11)
            if ($hazardRisk = $this->detectHazardZoneProximity($signals)) {
                $risks[] = $hazardRisk;
            }
        }

        // ✅ FIX: Selalu sertakan koordinat terbaru untuk setiap deteksi resiko
        foreach ($risks as &$risk) {
            $risk['latitude'] = (float) $latest->latitude;
            $risk['longitude'] = (float) $latest->longitude;
        }

        Cache::put($cacheKey, $risks, now()->addSeconds($this->cacheSeconds));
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
     * Progressive: info → waspada → bahaya
     * Aware of safe zones, time of day, and trail position
     */
    private function detectFatigue($signals, $jalur = null)
    {
        if ($signals->count() < 3) return null;

        $latest = $signals->first();

        // --- Skip self-comparison: hitung pergerakan antar sinyal ---
        $stationaryCount = 0;
        $comparisonCount = 0;
        $previousLat = null;
        $previousLng = null;
        $samples = $signals->take(5);

        foreach ($samples as $signal) {
            if ($previousLat === null) {
                $previousLat = $signal->latitude;
                $previousLng = $signal->longitude;
                continue;
            }

            $distance = $this->calculateDistance(
                $previousLat, $previousLng,
                $signal->latitude, $signal->longitude
            );

            if ($distance < 0.01) {
                $stationaryCount++;
            }
            $comparisonCount++;

            $previousLat = $signal->latitude;
            $previousLng = $signal->longitude;
        }

        if ($comparisonCount < 2) return null;
        if ($stationaryCount < $comparisonCount - 1) return null; // butuh dominan diam

        // --- Hitung durasi ---
        $newest = $samples->first();
        $oldest = $samples->last();
        if (!$oldest || !$oldest->created_at || !$newest->created_at) return null;

        $timeDiff = Carbon::parse($newest->created_at)
            ->diffInMinutes(Carbon::parse($oldest->created_at));

        if ($timeDiff < 15) return null;

        // --- Safe zone check ---
        // 1. Checkpoint/shelter/Camp Area
        $isInSafeZone = false;
        if ($jalur && $jalur->checkpoints) {
            foreach ($jalur->checkpoints as $cp) {
                $dist = $this->calculateDistance(
                    $latest->latitude, $latest->longitude,
                    $cp->latitude, $cp->longitude
                );
                if ($dist < 0.08) { // 80m dari checkpoint = zona aman
                    $isInSafeZone = true;
                    break;
                }
            }
        }

        // 2. Puncak gunung (Wajar berhenti lama buat selebrasi/foto)
        if (!$isInSafeZone && $latest->gunung && $latest->gunung->latitude) {
            $distToPeak = $this->calculateDistance(
                $latest->latitude, $latest->longitude,
                $latest->gunung->latitude, $latest->gunung->longitude
            );
            if ($distToPeak < 0.2) $isInSafeZone = true;
        }

        // --- Logika Cerdas: Malam Hari vs Tektok ---
        $hour = (int) Carbon::now()->format('H');
        $isNight = ($hour >= 19 || $hour < 5);

        if ($isInSafeZone) {
            if ($isNight) return null; // Sedang camp malam hari = Aman
            if ($timeDiff < 120) return null; // Istirahat siang di pos = Wajar (max 2 jam)
        } else {
            // DI LUAR ZONA AMAN (DI TENGAH JALUR)
            if ($isNight) {
                // Ekspedisi Malam/Tektok: Berhenti di tengah jalur malam hari sangat berbahaya (Hipo/Tersesat)
                if ($timeDiff < 30) return null; // Toleransi 30 menit (istirahat minum/napas)

                return [
                    'type' => 'fatigue',
                    'level' => 'high',
                    'message' => "DARURAT MALAM: Pendaki berhenti di tengah jalur selama {$timeDiff} menit saat jam ekspedisi malam. Resiko Hipotermia/Cedera tinggi.",
                    'action' => 'Segera hubungi pendaki atau kirim tim penyisir terdekat.',
                    'priority' => 1
                ];
            }
        }

        // --- Progressive alert (Default/Siang hari) ---
        if ($timeDiff >= 60) {
            return [
                'type' => 'fatigue',
                'level' => 'high',
                'message' => "Pendaki tidak bergerak selama {$timeDiff} menit di luar area istirahat.",
                'action' => 'Segera hubungi atau kirim tim pengecek',
                'priority' => 1
            ];
        }

        if ($timeDiff >= 30) {
            return [
                'type' => 'fatigue',
                'level' => 'medium',
                'message' => "Pendaki tidak bergerak selama {$timeDiff} menit. Perlu dikonfirmasi keadaan.",
                'action' => 'Coba hubungi pendaki untuk konfirmasi',
                'priority' => 2
            ];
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
        $latest = $signals->first();
        if (!$latest->jalur_id || !$latest->latitude || !$latest->longitude) return null;

        // Load path data from cache to avoid heavy DB/JSON parsing
        $cacheKey = "jalur_path_" . $latest->jalur_id;
        $pathPoints = \Illuminate\Support\Facades\Cache::remember($cacheKey, 3600, function() use ($latest) {
            $jalur = \App\Models\JalurModel::find($latest->jalur_id);
            if (!$jalur || !$jalur->path_json) return [];

            $geoJson = json_decode($jalur->path_json, true);
            if (!$geoJson || !isset($geoJson['features'][0]['geometry']['coordinates'])) return [];

            return $geoJson['features'][0]['geometry']['coordinates'];
        });

        if (empty($pathPoints)) return null;

        // Find minimum distance to any point in the trail
        $minDistance = 999;
        foreach ($pathPoints as $coord) {
            // GeoJSON is [lng, lat]
            $dist = $this->calculateDistance($latest->latitude, $latest->longitude, $coord[1], $coord[0]);
            if ($dist < $minDistance) $minDistance = $dist;
            if ($minDistance < 0.05) break; // Optimization: If within 50m, consider ON trail
        }

        // Threshold: 150 meters (0.15 km)
        if ($minDistance > 0.15) {
            return [
                'type' => 'Keluar Jalur',
                'level' => 'high',
                'message' => "Pendaki terdeteksi berada " . round($minDistance * 1000) . "m di luar jalur resmi.",
                'action' => 'Kirim peringatan: "Kembali ke jalur utama!"',
                'priority' => 1
            ];
        }

        return null;
    }

    /**
     * Detect nightfall risk (hiker still far from checkpoint at sunset)
     */
    private function detectNightfallRisk($signals, $jalur = null)
    {
        $hour = (int) Carbon::now()->format('H');
        // Only relevant near sunset (15:00–18:00)
        if ($hour < 15 || $hour >= 18) return null;

        $latest = $signals->first();
        if (!$latest || !$jalur || !$jalur->checkpoints || $jalur->checkpoints->isEmpty()) return null;

        // Check if far from next checkpoint
        $nearestCp = null;
        $minDist = 999999;
        foreach ($jalur->checkpoints as $cp) {
            $dist = $this->calculateDistance(
                $latest->latitude, $latest->longitude,
                $cp->latitude, $cp->longitude
            );
            if ($dist < $minDist) {
                $minDist = $dist;
                $nearestCp = $cp;
            }
        }

        // If more than 2km from nearest checkpoint near sunset
        if ($minDist > 2.0 && $minDist < 10) {
            $timeToDark = 18 - $hour;
            return [
                'type' => 'Resiko Senja',
                'level' => 'medium',
                'message' => "Matahari terbenam dalam {$timeToDark} jam. Jarak ke checkpoint terdekat " . round($minDist * 1000) . "m.",
                'action' => "Peringatkan pendaki untuk segera menuju {$nearestCp->nama_checkpoint}",
                'priority' => 3
            ];
        }

        return null;
    }

    /**
     * Quick check if coordinates are on or near the official trail.
     * 🛡️ FIX: Mendukung semua format GeoJSON (Feature, FeatureCollection, LineString, plain array).
     */
    private function checkOnTrail($lat, $lon, $jalurId): bool
    {
        if (!$lat || !$lon || !$jalurId) return false;

        $cacheKey = "jalur_path_{$jalurId}";
        $pathPoints = Cache::remember($cacheKey, 3600, function () use ($jalurId) {
            $jalur = \App\Models\JalurModel::find($jalurId);
            if (!$jalur || !$jalur->path_json) return [];

            $geoJson = json_decode($jalur->path_json, true);
            if (!$geoJson) return [];

            // Format: Feature (GeoJSON standard stored by JalurController)
            if (isset($geoJson['type']) && $geoJson['type'] === 'Feature') {
                return $geoJson['geometry']['coordinates'] ?? [];
            }

            // Format: FeatureCollection
            if (isset($geoJson['type']) && $geoJson['type'] === 'FeatureCollection') {
                foreach ($geoJson['features'] ?? [] as $feature) {
                    if (($feature['geometry']['type'] ?? '') === 'LineString') {
                        return $feature['geometry']['coordinates'] ?? [];
                    }
                }
            }

            // Format: LineString directly
            if (isset($geoJson['type']) && $geoJson['type'] === 'LineString') {
                return $geoJson['coordinates'] ?? [];
            }

            // Format: plain array of [lng, lat] pairs
            if (is_array($geoJson) && isset($geoJson[0]) && is_array($geoJson[0])) {
                return $geoJson;
            }

            return [];
        });

        if (empty($pathPoints)) return false;

        foreach ($pathPoints as $coord) {
            // GeoJSON: [lng, lat] — Indonesia: lng 95–141, lat -11–6
            if (isset($coord[0], $coord[1])) {
                $coordLat = (float) $coord[1];
                $coordLon = (float) $coord[0];
                $dist = $this->calculateDistance($lat, $lon, $coordLat, $coordLon);
                if ($dist < 0.05) return true; // within 50m of trail
            }
        }

        return false;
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

        // Threshold: 5 minutes, ignore if lost > 60 mins (stale data)
        if ($diffMinutes >= 5 && $diffMinutes < 60) {
            // PSAR Logic: Calculate Probability Area (Phase 5)
            // Base speed: 60m/minute (0.06 km/min)
            $baseSpeed = 0.06;

            $speedMultiplier = 1.0;
            if ($latest->user && isset($latest->user->hiking_level)) {
                $level = strtolower($latest->user->hiking_level);
                if ($level === 'expert' || $level === 'pro') $speedMultiplier = 1.3;
                if ($level === 'beginner') $speedMultiplier = 0.7;
            }

            $radiusKm = $diffMinutes * ($baseSpeed * $speedMultiplier);

            // PSAR SAFE ZONE Logic: If lost signal near Peak/Basecamp, ignore for first 30 mins
            if ($latest->gunung && $latest->gunung->latitude && $latest->gunung->longitude) {
                $distToPeak = $this->calculateDistance($latest->latitude, $latest->longitude, $latest->gunung->latitude, $latest->gunung->longitude);
                if ($distToPeak < 0.3 && $diffMinutes < 30) {
                    return null; // Likely resting or app closed at peak
                }
            }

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
