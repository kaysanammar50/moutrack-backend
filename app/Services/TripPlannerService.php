<?php

namespace App\Services;

use App\Http\Controllers\ApiWeatherController;
use App\Models\GunungModel;
use App\Models\JalurModel;
use App\Support\Utf8Sanitizer;
use Illuminate\Support\Carbon;

class TripPlannerService
{
    public function generate(GunungModel $gunung, int $duration, string $skillLevel, string $originCity = 'Lokal'): array
    {
        $duration = max(1, min(7, $duration));
        $gunung->loadMissing(['jalurs', 'gears', 'aturans', 'kondisis', 'guides']);

        $jalur = $this->resolvePrimaryTrail($gunung);
        $difficulty = $this->resolveDifficultyLabel($gunung, $jalur, $skillLevel);
        $isHard = in_array($difficulty, ['Sulit', 'Sangat Sulit', 'Ekstrem'], true);

        $cost = $this->buildCostBreakdown($gunung, $duration, $isHard, $skillLevel, $originCity);
        $live = $this->fetchLiveContext($gunung);

        return Utf8Sanitizer::cleanArray([
            'mountain' => $gunung->nama_gunung,
            'jalur' => $jalur?->nama_jalur,
            'height' => number_format((int) $gunung->tinggi_mdpl) . ' mdpl',
            'duration' => $duration . ' Hari',
            'difficulty' => $difficulty,
            'skill_level' => $this->skillLabel($skillLevel),
            'estimated_cost' => $cost['estimated_cost'],
            'cost_breakdown' => $cost['items'],
            'cost_total_min' => $cost['total_min'],
            'cost_total_max' => $cost['total_max'],
            'live_context' => $live,
            'itinerary' => $this->buildItinerary($gunung, $jalur, $duration, $skillLevel),
            'nutrition_plan' => $this->buildNutritionPlan($gunung, $duration, $isHard, $skillLevel), // NEW: Nutrition & Hydration
            'recommended_gear' => $this->recommendedGear($gunung, $duration, $isHard),
            'tips' => $this->buildTips($gunung, $jalur, $skillLevel, $difficulty, $live),
            'best_season' => $this->getBestSeason($gunung), // NEW: Best season
            'origin_city' => $originCity,
            'disclaimer' => 'Estimasi biaya dan nutrisi dihitung berdasarkan algoritma Mountrack. Cuaca dan kondisi fisik dapat mengubah kebutuhan aktual. Selalu utamakan keselamatan dan lapor darurat melalui fitur SOS aplikasi jika ragu.',
        ]);
    }

    private function getBestSeason(GunungModel $gunung): string
    {
        $lokasi = strtolower($gunung->lokasi ?? '');
        return match (true) {
            // Papua: Musim kemarau berbeda (Juni-November)
            stripos($lokasi, 'papua') !== false
            => 'Juni - November (Musim Kemarau Papua). Hindari mendaki Desember-Maret karena musim hujan tropis Papua yang ekstrem.',

            // Sumatera: Musim kemarau lebih pendek, basah lebih lama
            stripos($lokasi, 'sumatera') !== false ||
            stripos($lokasi, 'sumatra') !== false ||
            stripos($lokasi, 'aceh') !== false
            => 'Mei - September (Musim Kemarau Sumatera). Hindari mendaki Oktober-Desember karena curah hujan tinggi dan risiko longsor.',

            // Sulawesi & Nusa Tenggara: Lebih kering, musim kemarau lebih panjang
            stripos($lokasi, 'sulawesi') !== false ||
            stripos($lokasi, 'ntt') !== false ||
            stripos($lokasi, 'flores') !== false
            => 'April - November (Musim Kemarau Sulawesi/NTT). Wilayah ini lebih kering dari Jawa, tapi hindari Januari-Maret.',

            // Kalimantan: Hutan hujan tropis, basah sepanjang tahun tapi ada musim lebih kering
            stripos($lokasi, 'kalimantan') !== false
            => 'Juni - September (Periode Lebih Kering Kalimantan). Kalimantan basah sepanjang tahun, tapi periode ini relatif lebih kering. Waspada kabut tebal.',

            // Bali & NTB: Mirip Jawa tapi sedikit berbeda
            stripos($lokasi, 'bali') !== false ||
            stripos($lokasi, 'ntb') !== false ||
            stripos($lokasi, 'lombok') !== false
            => 'April - Oktober (Musim Kemarau). Hindari November-Maret, khususnya di jalur selatan yang rentan longsor saat hujan deras.',

            // Default: Jawa & umumnya Indonesia bagian barat
            default => 'Mei - Agustus (Musim Kemarau). Hindari mendaki pada bulan Desember-Februari karena risiko badai hujan dan petir tinggi.',
        };
    }

    private function buildNutritionPlan(GunungModel $gunung, int $duration, bool $isHard, string $skillLevel): array
    {
        $baseCalories = $isHard ? 3500 : 2500;
        if ($skillLevel === 'beginner') {
            $baseCalories += 300; // Beginners burn more due to inefficiency
        }

        $baseWaterPerDay = $isHard ? 3.5 : 2.5; // liters
        $totalCalories = $baseCalories * $duration;
        $totalWater = $baseWaterPerDay * $duration;

        return [
            'calories_per_day' => number_format($baseCalories) . ' kcal',
            'total_calories' => number_format($totalCalories) . ' kcal',
            'water_per_day' => $baseWaterPerDay . ' Liter',
            'total_water_needed' => $totalWater . ' Liter',
            'food_recommendations' => [
                'Karbohidrat Kompleks (Oatmeal, Roti Gandum, Nasi)',
                'Protein Cepat (Sosis bakar, Telur rebus, Ikan sarden)',
                'Energi Instan (Cokelat bar, Madu, Kurma, Gula merah)',
                'Elektrolit (Oralit atau minuman isotonik serbuk)'
            ]
        ];
    }

    /**
     * Konteks di-fetch ulang setiap kali user menekan "Buat Rencana" (bukan cache lama).
     */
    private function fetchLiveContext(GunungModel $gunung): array
    {
        $now = Carbon::now()->toIso8601String();

        $latestKondisi = $gunung->kondisis->sortByDesc('updated_at')->first();

        $weather = null;
        try {
            $response = app(ApiWeatherController::class)->show($gunung->id);
            $json = json_decode($response->getContent(), true);
            if ($json && ($json['success'] ?? false)) {
                $w = $json['data'];
                $weather = [
                    'description' => $w['description'] ?? $w['cuaca'] ?? null,
                    'temperature' => $w['temperature'] ?? $w['suhu'] ?? null,
                    'wind_speed' => $w['wind_speed'] ?? $w['angin'] ?? null,
                    'source' => 'BMKG via Mountrack API',
                ];
            }
        } catch (\Throwable $e) {
            \Log::warning('Trip planner weather: ' . $e->getMessage());
        }

        return [
            'generated_at' => $now,
            'mountain_status' => $gunung->status === 'buka' ? 'BUKA' : 'TUTUP',
            'mountain_status_raw' => $gunung->status,
            'weather' => $weather,
            'trail_condition' => $latestKondisi ? [
                'level' => $latestKondisi->level ?? null,
                'status' => $latestKondisi->status ?? null,
                'description' => Utf8Sanitizer::clean($latestKondisi->kondisi ?? $latestKondisi->cuaca_desc ?? ''),
                'updated_at' => $latestKondisi->updated_at?->toIso8601String(),
            ] : null,
            'guides_available' => $gunung->guides->count(),
        ];
    }

    private function buildCostBreakdown(GunungModel $gunung, int $duration, bool $isHard, string $skillLevel, string $originCity = 'Lokal'): array
    {
        $height = (int) $gunung->tinggi_mdpl;
        $items = [];
        $totalMin = 0;
        $totalMax = 0;

        $officialFee = (int) $gunung->aturans->where('biaya', '>', 0)->max('biaya');

        if ($officialFee > 0) {
            $items[] = [
                'label' => 'Retribusi / tiket pendakian resmi',
                'amount_min' => $officialFee,
                'amount_max' => $officialFee,
                'unit' => 'per orang',
                'source' => 'database',
                'source_detail' => 'aturan_gunung.biaya',
            ];
            $totalMin += $officialFee;
            $totalMax += $officialFee;
        } else {
            $fallback = $isHard ? 35_000 : 25_000;
            $items[] = [
                'label' => 'Retribusi / tiket (estimasi)',
                'amount_min' => $fallback,
                'amount_max' => $fallback,
                'unit' => 'per orang',
                'source' => 'estimasi',
                'source_detail' => 'Admin belum mengisi biaya resmi di aturan gunung',
            ];
            $totalMin += $fallback;
            $totalMax += $fallback;
        }

        $logistikDay = $isHard ? [100_000, 180_000] : [70_000, 130_000];
        $logMin = $logistikDay[0] * $duration;
        $logMax = $logistikDay[1] * $duration;
        $items[] = [
            'label' => 'Logistik & konsumsi',
            'amount_min' => $logMin,
            'amount_max' => $logMax,
            'unit' => "per orang, {$duration} hari",
            'source' => 'estimasi',
            'source_detail' => 'Berdasarkan durasi dan tingkat kesulitan',
        ];
        $totalMin += $logMin;
        $totalMax += $logMax;

        // Transportasi cerdas berdasarkan region/pulau
        $transportMin = $height >= 3000 ? 120_000 : 80_000;
        $transportMax = $height >= 3000 ? 350_000 : 220_000;

        $originCityLower = strtolower(trim($originCity));
        $mountainProvLower = strtolower($gunung->lokasi ?? '');

        // Helper untuk mendeteksi Pulau/Region
        $getRegion = function ($text) {
            $text = strtolower($text);
            $regions = [
                'jawa' => ['jawa', 'jakarta', 'bogor', 'depok', 'tangerang', 'bekasi', 'banten', 'bandung', 'semarang', 'jogja', 'yogyakarta', 'solo', 'surabaya', 'malang', 'banyuwangi', 'jember'],
                'sumatera' => ['sumatera', 'sumatra', 'aceh', 'medan', 'padang', 'pekanbaru', 'riau', 'jambi', 'bengkulu', 'palembang', 'lampung', 'bukittinggi'],
                'nusa_tenggara' => ['bali', 'denpasar', 'nusa tenggara', 'ntb', 'ntt', 'lombok', 'mataram', 'bima', 'kupang', 'sumbawa'],
                'sulawesi' => ['sulawesi', 'makassar', 'manado', 'palu', 'kendari', 'gorontalo'],
                'kalimantan' => ['kalimantan', 'pontianak', 'palangkaraya', 'banjarmasin', 'samarinda', 'balikpapan', 'tarakan', 'borneo'],
                'papua' => ['papua', 'jayapura', 'sorong', 'manokwari', 'merauke', 'mimika', 'irian']
            ];

            foreach ($regions as $regionName => $keywords) {
                foreach ($keywords as $keyword) {
                    if (strpos($text, $keyword) !== false)
                        return $regionName;
                }
            }
            return 'unknown';
        };

        if ($originCityLower !== 'lokal' && $mountainProvLower) {
            $originRegion = $getRegion($originCityLower);
            $mountainRegion = $getRegion($mountainProvLower);

            if ($originRegion !== 'unknown' && $mountainRegion !== 'unknown') {
                if ($originRegion !== $mountainRegion) {
                    // Beda Pulau = Tiket Pesawat / Kapal Jarak Jauh
                    $transportMin = 1_200_000;
                    $transportMax = 3_500_000;

                    // Khusus Papua sangat mahal
                    if ($originRegion === 'papua' || $mountainRegion === 'papua') {
                        $transportMin = 3_000_000;
                        $transportMax = 8_000_000;
                    }
                } else {
                    // Satu Pulau tapi beda provinsi/kota (Asumsi Transport Darat/Kereta)
                    // Cek apakah persis nama kotanya sama dengan lokasi (Lokal)
                    if (strpos($mountainProvLower, $originCityLower) === false) {
                        $transportMin = 250_000;
                        $transportMax = 700_000;
                    }
                }
            } else {
                // Jika tidak terdeteksi, fallback ke beda provinsi generik
                if (strpos($mountainProvLower, $originCityLower) === false) {
                    $transportMin = 300_000;
                    $transportMax = 800_000;
                }
            }
        }

        $items[] = [
            'label' => 'Transport ke basecamp (' . ucwords($originCity) . ')',
            'amount_min' => $transportMin,
            'amount_max' => $transportMax,
            'unit' => 'per orang (PP)',
            'source' => 'AI estimasi',
            'source_detail' => 'Berdasarkan domisili keberangkatan dan lokasi gunung',
        ];
        $totalMin += $transportMin;
        $totalMax += $transportMax;

        $needsGuide = $skillLevel !== 'advanced' && ($isHard || $height >= 3000);
        if ($needsGuide) {
            $guide = $this->guideEstimateRange($height);
            $items[] = [
                'label' => 'Guide / Porter (Sangat Disarankan)',
                'amount_min' => $guide[0],
                'amount_max' => $guide[1],
                'unit' => 'per rombongan / trip',
                'source' => 'estimasi',
                'source_detail' => 'Ketinggian ' . $height . ' mdpl membutuhkan pendampingan profesional untuk keamanan',
            ];
            $totalMin += $guide[0];
            $totalMax += $guide[1];
        }

        // Additional emergency contingency (10%)
        $contingency = (int) ($totalMin * 0.1);
        $items[] = [
            'label' => 'Dana Darurat (Contingency Fund)',
            'amount_min' => $contingency,
            'amount_max' => (int) ($totalMax * 0.15),
            'unit' => 'per orang',
            'source' => 'sistem',
            'source_detail' => 'Cadangan wajib 10-15% dari total dana untuk evakuasi atau logistik darurat'
        ];
        $totalMin += $contingency;
        $totalMax += (int) ($totalMax * 0.15);

        return [
            'items' => $items,
            'total_min' => $totalMin,
            'total_max' => $totalMax,
            'estimated_cost' => $this->formatRupiahRange($totalMin, $totalMax),
        ];
    }

    private function guideEstimateRange(int $heightMdpl): array
    {
        if ($heightMdpl >= 3800) {
            return [600_000, 1_500_000];
        }
        if ($heightMdpl >= 3000) {
            return [400_000, 900_000];
        }

        return [250_000, 600_000];
    }

    private function formatRupiahRange(int $min, int $max): string
    {
        if ($min === $max) {
            return 'Rp ' . number_format($min, 0, ',', '.');
        }

        return 'Rp ' . number_format($min, 0, ',', '.') . ' - Rp ' . number_format($max, 0, ',', '.');
    }

    private function formatRupiah(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    private function resolvePrimaryTrail(GunungModel $gunung): ?JalurModel
    {
        return $gunung->jalurs()
            ->orderByRaw("CASE WHEN path_json IS NOT NULL AND path_json != '' AND path_json != 'null' THEN 0 ELSE 1 END")
            ->orderBy('nama_jalur')
            ->first();
    }

    private function resolveDifficultyLabel(GunungModel $gunung, ?JalurModel $jalur, string $skillLevel): string
    {
        $trailLevel = strtolower((string) ($jalur?->tingkat_kesulitan ?? ''));
        $map = [
            'mudah' => 'Mudah',
            'easy' => 'Mudah',
            'sedang' => 'Sedang',
            'medium' => 'Sedang',
            'sulit' => 'Sulit',
            'hard' => 'Sulit',
            'sangat sulit' => 'Sangat Sulit',
            'extreme' => 'Ekstrem',
        ];

        foreach ($map as $key => $label) {
            if (str_contains($trailLevel, $key)) {
                return $this->adjustForSkill($label, $skillLevel, (int) $gunung->tinggi_mdpl);
            }
        }

        $height = (int) $gunung->tinggi_mdpl;
        if ($height >= 3800) {
            return $this->adjustForSkill('Sangat Sulit', $skillLevel, $height);
        }
        if ($height >= 3000) {
            return $this->adjustForSkill('Sulit', $skillLevel, $height);
        }
        if ($height >= 2000) {
            return $this->adjustForSkill('Sedang', $skillLevel, $height);
        }

        return $this->adjustForSkill('Mudah', $skillLevel, $height);
    }

    private function adjustForSkill(string $base, string $skillLevel, int $heightMdpl): string
    {
        if ($skillLevel === 'advanced') {
            return $base;
        }
        if ($skillLevel === 'intermediate' && in_array($base, ['Sangat Sulit', 'Ekstrem'], true)) {
            return 'Sulit';
        }
        if ($skillLevel === 'beginner') {
            if (in_array($base, ['Sangat Sulit', 'Ekstrem', 'Sulit'], true) || $heightMdpl >= 3200) {
                return 'Sulit (disarankan pendamping berpengalaman)';
            }
        }

        return $base;
    }

    private function skillLabel(string $skillLevel): string
    {
        return match ($skillLevel) {
            'beginner' => 'Pemula',
            'intermediate' => 'Menengah',
            'advanced' => 'Mahir',
            default => 'Menengah',
        };
    }

    private function buildItinerary(GunungModel $gunung, ?JalurModel $jalur, int $duration, string $skillLevel): array
    {
        $trailName = Utf8Sanitizer::clean($jalur?->nama_jalur) ?: 'Jalur Utama';
        $estimasi = Utf8Sanitizer::clean($jalur?->estimasi_waktu) ?: '6-8 jam';
        $steps = [];

        if ($duration === 1) {
            $steps['Hari 1'] = [
                'title' => 'Tektok (One-Day Hike)',
                'desc' => "Pendakian cepat via {$trailName}. Mulai pendakian sebelum matahari terbit. Target summit siang hari dan harus sudah turun sebelum gelap. Fisik ekstra dituntut."
            ];
            return $steps;
        }

        $steps['Hari 1'] = [
            'title' => 'Keberangkatan & Aklimatisasi Awal',
            'desc' => "Tiba di basecamp {$gunung->nama_gunung}. Lakukan registrasi ulang, cek kelengkapan gear (SOP Mountrack), dan mulai tracking santai via {$trailName}. Buka tenda di pos perkemahan sebelum jam 4 sore untuk adaptasi suhu."
        ];

        if ($duration === 2) {
            $steps['Hari 2'] = [
                'title' => 'Summit Attack & Perjalanan Pulang',
                'desc' => "Bangun dini hari (02:00-03:00) bawa daypack ringan untuk serangan puncak. Nikmati sunrise, foto dengan plang {$gunung->nama_gunung}. Turun ke tenda, packing, dan kembali ke basecamp sore harinya."
            ];
            return $steps;
        }

        for ($d = 2; $d < $duration; $d++) {
            $steps["Hari {$d}"] = [
                'title' => 'Penjelajahan Hutan & Elevasi Tinggi',
                'desc' => "Bangun pagi, sarapan kaya karbohidrat, dan lanjut naik ke pos berikutnya. Jaga ritme detak jantung sesuai level ({$this->skillLabel($skillLevel)}). Laporkan kordinat di zona sinyal memakai SOS Mountrack."
            ];
        }
        $steps["Hari {$duration}"] = [
            'title' => 'Summit Attack & Turun Gunung',
            'desc' => "Mulai pendakian puncak dini hari untuk mengejar sunrise. Setelah kembali ke tenda terakhir, packing penuh, sapu bersih sampah (Leave No Trace!), dan turun kembali ke basecamp."
        ];

        return $steps;
    }

    private function recommendedGear(GunungModel $gunung, int $duration, bool $isHard): array
    {
        $gunung->loadMissing(['gears' => fn($q) => $q->select('gears.id', 'gears.nama_gear', 'gears.kategori')]);

        $fromDb = $gunung->gears
            ->pluck('nama_gear')
            ->map(fn($name) => Utf8Sanitizer::clean($name))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $defaults = [
            'Sepatu hiking (grip anti-slip)',
            'Carrier 30-60L',
            'Jaket Gunung (Windproof & Waterproof)',
            'Headlamp + Baterai Cadangan',
            'Botol air minum (min. 2L)',
            'P3K Pribadi & Thermal Blanket',
            'Powerbank & Pelindung HP (Drybag)',
        ];

        if ($isHard || (int) $gunung->tinggi_mdpl >= 3000) {
            $defaults[] = 'Sleeping bag (comfort sesuai suhu puncak)';
            $defaults[] = 'Trekking pole';
            $defaults[] = 'Sarung tangan dan buff';
        }

        if ($duration >= 3) {
            $defaults[] = 'Perlengkapan camping ringan';
            $defaults[] = 'Tabung gas mini + kompor (jika diizinkan)';
        }

        $merged = array_values(array_unique(array_merge($fromDb, $defaults)));

        return array_slice($merged, 0, 12);
    }

    private function buildTips(GunungModel $gunung, ?JalurModel $jalur, string $skillLevel, string $difficulty, array $live): array
    {
        $statusTip = $gunung->status === 'buka'
            ? 'saat ini BUKA'
            : 'saat ini TUTUP - tunda pendakian';

        $tips = [
            'Unduh peta offline dan aktifkan GPS di aplikasi Mountrack sebelum naik.',
            "Status gunung: {$statusTip} (diperbarui saat rencana dibuat).",
        ];

        if (!empty($live['weather']['description'])) {
            $temp = $live['weather']['temperature'] ?? null;
            $tempStr = $temp !== null ? " ({$temp} C)" : '';
            $tips[] = 'Cuaca BMKG terkini: ' . $live['weather']['description'] . $tempStr;
        }

        if (!empty($live['trail_condition']['description'])) {
            $tips[] = 'Kondisi jalur: ' . $live['trail_condition']['description'];
        }

        if ($jalur && !empty($jalur->path_json)) {
            $nama = Utf8Sanitizer::clean($jalur->nama_jalur);
            $tips[] = "Jalur {$nama} memiliki data GPX - gunakan preview peta di aplikasi.";
        }

        if ($skillLevel === 'beginner' && str_contains($difficulty, 'Sulit')) {
            $tips[] = 'Level pengalaman Anda di bawah tingkat jalur; pertimbangkan guide lokal atau pendakian bersama tim berpengalaman.';
        }

        if ((int) $gunung->tinggi_mdpl >= 3000) {
            $tips[] = 'Waspadai gejala AMS; turun jika mual, pusing, atau sesak memburuk.';
        }

        $tips[] = 'Konfirmasi biaya retribusi dan guide di pos registrasi basecamp sebelum berangkat.';

        return $tips;
    }
}
