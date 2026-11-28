<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

/**
 * Volcano Service - Integrasi dengan MAGMA Indonesia (PVMBG)
 * Menarik status level aktivitas gunung api secara real-time.
 */
class VolcanoService
{
    // API Magma Indonesia (v1)
    protected $endpoint = 'https://magma.vsi.esdm.go.id/api/v1/gunung-api/pengamatan';

    /**
     * Ambil status semua gunung api aktif di Indonesia
     */
    public function getActiveVolcanoStatus()
    {
        return Cache::remember('magma_volcano_status', 1800, function () {
            try {
                $response = Http::timeout(15)->get($this->endpoint);
                if ($response->successful()) {
                    return $response->json()['data'] ?? [];
                }
                return [];
            } catch (\Exception $e) {
                Log::error("VolcanoService Error: " . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Ambil status spesifik untuk satu gunung berdasarkan nama
     */
    public function getStatusByMountainName($name)
    {
        $all = $this->getActiveVolcanoStatus();
        if (empty($all)) return null;

        // Normalisasi nama (misal: "Gunung Merapi" -> "Merapi")
        $cleanName = str_replace(['Gunung', 'G.'], '', $name);
        $cleanName = trim(strtolower($cleanName));

        foreach ($all as $volcano) {
            $vName = strtolower($volcano['nama'] ?? '');
            if (str_contains($vName, $cleanName)) {
                return [
                    'name' => $volcano['nama'],
                    'level' => $this->mapLevel($volcano['level']),
                    'status' => $volcano['status'],
                    'recommendation' => $volcano['rekomendasi'],
                    'visual' => $volcano['visual'],
                    'last_report' => $volcano['waktu_lapor'],
                    'source' => 'MAGMA Indonesia (PVMBG)'
                ];
            }
        }

        return null;
    }

    private function mapLevel($levelText)
    {
        // Map: Level I (Normal), Level II (Waspada), Level III (Siaga), Level IV (Awas)
        if (str_contains($levelText, 'IV') || str_contains($levelText, 'Awas')) return 4;
        if (str_contains($levelText, 'III') || str_contains($levelText, 'Siaga')) return 3;
        if (str_contains($levelText, 'II') || str_contains($levelText, 'Waspada')) return 2;
        return 1; // Default Normal
    }
}
