<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GunungModel;
use App\Models\AturanModel;
use App\Models\KondisiModel;
use App\Models\PhotoModel;


use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ApiGunungController extends Controller
{
    /**
     * LIST GUNUNG - Tampilkan semua gunung
     * GET /api/gunung
     * 
     * Optional query params:
     * ?sort=rating_desc   → Urutkan by rating tertinggi
     * ?sort=tinggi_desc   → Urutkan by tinggi gunung
     * ?limit=10           → Batasi jumlah data
     */
    public function index(Request $request)
    {
        $userId = $request->user() ? $request->user()->id_user : null;

        // 🛡️ FIX: Eager load jalurs dan favorites (milik user saat ini saja) untuk hindari N+1 query
        $query = GunungModel::with(['jalurs', 'favorites' => function ($q) use ($userId) {
            if ($userId) {
                $q->where('id_user', $userId);
            } else {
                $q->whereRaw('1 = 0'); // Jangan load apa-apa jika tidak login
            }
        }]);

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'rating_desc':
                    $query->orderBy('rating_avg', 'desc');
                    break;
                case 'rating_asc':
                    $query->orderBy('rating_avg', 'asc');
                    break;
                case 'tinggi_desc':
                    $query->orderBy('tinggi_mdpl', 'desc');
                    break;
                case 'tinggi_asc':
                    $query->orderBy('tinggi_mdpl', 'asc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Limit & Pagination
        $limit = min(max((int) $request->input('limit', 15), 1), 100);
        $gunungs = $query->paginate($limit);

        // 🛡️ FIX: Batch query trending data (1 query total, bukan N query)
        $gunungIds = collect($gunungs->items())->pluck('id');
        $trendingData = \App\Models\SignalPoint::whereIn('gunung_id', $gunungIds)
            ->where('created_at', '>=', now()->subDay())
            ->selectRaw('gunung_id, COUNT(DISTINCT user_id) as active_count')
            ->groupBy('gunung_id')
            ->pluck('active_count', 'gunung_id');

        // Format response
        $data = collect($gunungs->items())->map(function ($gunung) use ($request, $trendingData) {
            // Ambil kesulitan dari jalur pertama (sudah eager loaded)
            $firstJalur = $gunung->jalurs->first();
            $difficulty = $firstJalur ? $firstJalur->tingkat_kesulitan : 'Moderate';

            $activeHikers = $trendingData[$gunung->id] ?? 0;
            $isTrending = $activeHikers >= 5;

            $hasGpx = $gunung->jalurs->contains(function ($jalur) {
                return !empty($jalur->path_json);
            });

            return [
                'id' => $gunung->id,
                'nama_gunung' => $gunung->nama_gunung,
                'tinggi_mdpl' => $gunung->tinggi_mdpl,
                'lokasi' => $gunung->lokasi,
                'status' => $gunung->status,
                'deskripsi' => substr($gunung->deskripsi, 0, 150) . '...',
                'foto' => $gunung->foto_url,
                'rating_avg' => (float) $gunung->rating_avg,
                'total_reviews' => $gunung->total_reviews,
                'difficulty' => $difficulty, 
                'latitude' => (double) $gunung->latitude,
                'longitude' => (double) $gunung->longitude,
                'terrain_type' => $gunung->terrain_type,
                'is_trending' => $isTrending,
                'active_hikers' => $activeHikers,
                'has_gpx' => $hasGpx,
                'created_at' => $gunung->created_at->format('Y-m-d H:i:s'),
                'is_favorited' => $gunung->favorites->isNotEmpty(),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data gunung berhasil diambil',
            'data' => $data,
            'meta' => [
                'current_page' => $gunungs->currentPage(),
                'last_page' => $gunungs->lastPage(),
                'per_page' => $gunungs->perPage(),
                'total' => $gunungs->total(),
            ]
        ], 200);
    }

    /**
     * DETAIL GUNUNG - Tampilkan detail lengkap gunung
     * GET /api/gunung/{id}
     * 
     * Include: jalur, guide, aturan, kondisi
     */
    public function show($id, Request $request)
    {
        $gunung = GunungModel::with([
            'jalurs',
            'guides',
            'aturans',
            'kondisis.jalur',
            'gears'
        ])->find($id);

        if (!$gunung) {
            return response()->json([
                'success' => false,
                'message' => 'Gunung tidak ditemukan'
            ], 404);
        }

            $hasGpx = $gunung->jalurs->contains(function ($jalur) {
                return !empty($jalur->path_json);
            });

            return response()->json([
                'success' => true,
                'message' => 'Detail gunung berhasil diambil',
                'data' => [
                    'id' => $gunung->id,
                    'nama_gunung' => $gunung->nama_gunung,
                    'tinggi_mdpl' => $gunung->tinggi_mdpl,
                    'lokasi' => $gunung->lokasi,
                    'status' => $gunung->status, // Added status
                    'deskripsi' => $gunung->deskripsi,
                    'foto' => $gunung->foto_url,
                    'rating_avg' => (float) $gunung->rating_avg,
                    'total_reviews' => $gunung->total_reviews,
                    'has_gpx' => $hasGpx,
                
                // Jalur-jalur pendakian
                'latitude' => $gunung->latitude ? (double) $gunung->latitude : null,
                'longitude' => $gunung->longitude ? (double) $gunung->longitude : null,
                'jalur' => $gunung->jalurs->map(function ($jalur) {
                    return [
                        'id' => $jalur->id,
                        'nama_jalur' => $jalur->nama_jalur,
                        'estimasi_waktu' => $jalur->estimasi_waktu,
                        'tingkat_kesulitan' => $jalur->tingkat_kesulitan,
                        'deskripsi' => substr($jalur->deskripsi, 0, 100) . '...',
                        'foto_peta' => $jalur->foto_peta_url,
                        'has_gpx' => !empty($jalur->path_json),
                    ];
                }),

                // Guide/Porter
                'guide' => $gunung->guides->map(function ($guide) {
                    return [
                        'id' => $guide->id,
                        'nama_guide' => $guide->nama_guide,
                        'kontak' => $guide->kontak,
                        'bahasa_dikuasai' => $guide->bahasa_dikuasai,
                        'pengalaman' => $guide->pengalaman,
                        'rating' => (float) $guide->rating,
                    ];
                }),

                // Aturan & Persyaratan
                'aturan' => $gunung->aturans->map(function ($aturan) {
                    return [
                        'id' => $aturan->id,
                        'aturan' => $aturan->aturan,
                        'persyaratan' => $aturan->persyaratan,
                        'biaya' => $aturan->biaya,
                    ];
                }),

                // Kondisi (termasuk sumber air)
                'kondisi' => $gunung->kondisis->map(function ($kondisi) {
                    return [
                        'id' => $kondisi->id,
                        'kondisi' => $kondisi->kondisi,
                        'sumber' => $kondisi->sumber, // Info sumber air
                        'jalur' => $kondisi->jalur ? $kondisi->jalur->nama_jalur : null,
                    ];
                }),

                // Persyaratan Alat (Gears)
                'gears' => $gunung->gears->map(function ($gear) {
                    return [
                        'id' => $gear->id,
                        'nama_gear' => $gear->nama_gear,
                        'kategori' => $gear->kategori
                    ];
                }),

                'is_favorited' => $request->user() 
                    ? $gunung->isFavoritedBy($request->user()->id_user) 
                    : false,
                
                'created_at' => $gunung->created_at->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * SEARCH GUNUNG - Cari gunung by nama/lokasi
     * GET /api/gunung/search?q=merapi
     */
    public function search(Request $request)
    {
        $keyword = $request->input('q');

        if (!$keyword) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter q (keyword) diperlukan'
            ], 400);
        }

        $gunungs = GunungModel::where('nama_gunung', 'LIKE', "%{$keyword}%")
            ->orWhere('lokasi', 'LIKE', "%{$keyword}%")
            ->with('jalurs')
            ->get();

        // 🛡️ FIX: Response key konsisten ('success') + hapus dead code
        if ($gunungs->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Gunung tidak ditemukan',
                'data' => []
            ], 404);
        }

        $data = $gunungs->map(function ($gunung) use ($request) {
            $hasGpx = $gunung->jalurs->contains(function ($jalur) {
                return !empty($jalur->path_json);
            });

            return [
                'id' => $gunung->id,
                'nama_gunung' => $gunung->nama_gunung,
                'tinggi_mdpl' => $gunung->tinggi_mdpl,
                'lokasi' => $gunung->lokasi,
                'foto' => $gunung->foto_url,
                'rating_avg' => (float) $gunung->rating_avg,
                'has_gpx' => $hasGpx,
                'is_favorited' => $request->user() 
                    ? $gunung->isFavoritedBy($request->user()->id_user) 
                    : false,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => "Ditemukan {$gunungs->count()} gunung",
            'data' => $data
        ], 200);
    }

    /**
     * FILTER GUNUNG - Filter berdasarkan tingkat kesulitan jalur
     * GET /api/gunung/filter?kesulitan=sedang
     * 
     * Kesulitan: mudah, sedang, sulit, sangat sulit
     */
    public function filter(Request $request)
    {
        $kesulitan = $request->input('kesulitan');

        if (!$kesulitan) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter kesulitan diperlukan'
            ], 400);
        }

        // Cari gunung yang punya jalur dengan kesulitan tertentu
        $gunungs = GunungModel::whereHas('jalurs', function ($query) use ($kesulitan) {
            $query->where('tingkat_kesulitan', 'LIKE', "%{$kesulitan}%");
        })->with('jalurs')->get();

        $data = $gunungs->map(function ($gunung) use ($request, $kesulitan) {
            // Filter jalur sesuai kesulitan
            $jalurFiltered = $gunung->jalurs->filter(function ($jalur) use ($kesulitan) {
                return stripos($jalur->tingkat_kesulitan, $kesulitan) !== false;
            });

            $hasGpx = $gunung->jalurs->contains(function ($jalur) {
                return !empty($jalur->path_json);
            });

            return [
                'id' => $gunung->id,
                'nama_gunung' => $gunung->nama_gunung,
                'tinggi_mdpl' => $gunung->tinggi_mdpl,
                'lokasi' => $gunung->lokasi,
                'foto' => $gunung->foto_url,
                'rating_avg' => (float) $gunung->rating_avg,
                'has_gpx' => $hasGpx,
                'jalur_tersedia' => $jalurFiltered->map(function ($jalur) {
                    return [
                        'id' => $jalur->id,
                        'nama_jalur' => $jalur->nama_jalur,
                        'tingkat_kesulitan' => $jalur->tingkat_kesulitan,
                    ];
                }),
                'is_favorited' => $request->user() 
                    ? $gunung->isFavoritedBy($request->user()->id_user) 
                    : false,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => "Ditemukan {$gunungs->count()} gunung dengan jalur {$kesulitan}",
            'data' => $data
        ], 200);
    }

    /**
     * KONDISI GUNUNG - Kondisi & sumber air
     * GET /api/gunung/{gunung_id}/kondisi
     */
    public function kondisi($gunung_id)
    {
        $kondisis = KondisiModel::where('gunung_id', $gunung_id)
            ->with('jalur')
            ->get();

        $data = $kondisis->map(function ($kondisi) {
            return [
                'id' => $kondisi->id,
                'kondisi' => $kondisi->kondisi,
                'sumber' => $kondisi->sumber,
                'jalur' => $kondisi->jalur ? [
                    'id' => $kondisi->jalur->id,
                    'nama_jalur' => $kondisi->jalur->nama_jalur,
                ] : null,
                'updated_at' => $kondisi->updated_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data kondisi gunung berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * ATURAN GUNUNG - Aturan, persyaratan, biaya
     * GET /api/gunung/{gunung_id}/aturan
     */
    public function aturan($gunung_id)
    {
        $aturans = AturanModel::where('gunung_id', $gunung_id)->get();

        $data = $aturans->map(function ($aturan) {
            return [
                'id' => $aturan->id,
                'aturan' => $aturan->aturan,
                'persyaratan' => $aturan->persyaratan,
                'biaya' => $aturan->biaya,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data aturan gunung berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * GALERI FOTO - Foto-foto gunung (banyak foto)
     * GET /api/gunung/{gunung_id}/photos
     */
    public function photos($gunung_id)
    {
        $photos = PhotoModel::where('gunung_id', $gunung_id)->get();

        $data = $photos->map(function ($photo) {
            return [
                'id' => $photo->id_photo,
                'photo_url' => $photo->photo_url, // URL lengkap
                'caption' => $photo->caption,
                'created_at' => $photo->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Galeri foto gunung berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * PERSYARATAN ALAT - Persyaratan alat per gunung
     * GET /api/gunung/{gunung_id}/gears
     */
    public function gears($gunung_id)
    {
        $gunung = GunungModel::with(['gears' => function($query) {
            $query->select('gears.id', 'gears.nama_gear', 'gears.kategori', 'gears.deskripsi');
        }])->find($gunung_id);

        if (!$gunung) {
            return response()->json([
                'success' => false,
                'message' => 'Data gunung tidak ditemukan',
            ], 404);
        }

        // Format data to include pivot info neatly
        $data = $gunung->gears->map(function($gear) {
            return [
                'id' => $gear->id,
                'nama_gear' => $gear->nama_gear,
                'kategori' => $gear->kategori,
                'deskripsi' => $gear->deskripsi,
                'trip_type' => $gear->pivot->trip_type,
                'min_quantity' => $gear->pivot->min_quantity,
                'unit' => $gear->pivot->unit,
                'is_per_day' => (bool)$gear->pivot->is_per_day,
                'catatan_khusus' => $gear->pivot->catatan_khusus,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data persyaratan alat berhasil diambil',
            'data'    => $data
        ]);
    }
    /**
     * MAP DATA - Ambil GeoJSON Jalur & Checkpoints
     * GET /api/jalur/{jalur_id}/map-data
     */
    public function mapData($jalur_id)
    {
        $jalur = \App\Models\JalurModel::with(['checkpoints' => function($q) {
            $q->orderBy('urutan', 'asc');
        }])->find($jalur_id);

        if (!$jalur) {
            return response()->json([
                'success' => false,
                'message' => 'Jalur tidak ditemukan'
            ], 404);
        }

        // Ambil data tambahan untuk keamanan
        $gunung_id = $jalur->gunung_id;
        $waterSources = \App\Models\WaterSource::where('gunung_id', $gunung_id)->where('is_verified', true)->get();
        $reports = \App\Models\ReportModel::where('gunung_id', $gunung_id)->where('status', 'verified')->get();
        $hazards = \App\Models\HazardZone::where('gunung_id', $gunung_id)->where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'message' => 'Data peta berhasil diambil',
            'data' => [
                'jalur_id' => $jalur->id,
                'nama_jalur' => $jalur->nama_jalur,
                'path_json' => $jalur->path_json 
                    ? (is_string($jalur->path_json) ? $jalur->path_json : json_encode($jalur->path_json)) 
                    : null,
                'checkpoints' => $this->buildCheckpointPayload($jalur->checkpoints, $jalur->path_json),
                'water_sources' => $waterSources->map(function($ws) {
                    return [
                        'id' => $ws->id,
                        'name' => $ws->nama_lokasi,
                        'lat' => (double)$ws->latitude,
                        'lng' => (double)$ws->longitude,
                        'status' => $ws->status
                    ];
                }),
                'trail_reports' => $reports->map(function($rp) {
                    return [
                        'id' => $rp->id,
                        'description' => $rp->laporan,
                        'lat' => (double)$rp->latitude,
                        'lng' => (double)$rp->longitude,
                        'foto' => $rp->foto ? asset('storage/'.$rp->foto) : null,
                        'time' => $rp->created_at->diffForHumans()
                    ];
                }),
                'hazard_zones' => $hazards->map(function($hz) {
                    return [
                        'id' => $hz->id,
                        'name' => $hz->name,
                        'type' => $hz->type,
                        'lat' => (double)$hz->latitude,
                        'lng' => (double)$hz->longitude,
                        'radius' => $hz->radius_meter
                    ];
                })
            ]
        ], 200);
    }

    /**
     * REAL-TIME CONDITION (Weather + Earthquakes)
     * GET /api/gunung/{id}/realtime-condition
     */
    public function realtimeCondition($id)
    {
        $gunung = GunungModel::find($id);
        if (!$gunung) return response()->json(['success' => false, 'message' => 'Not found'], 404);

        $weather = $this->getOpenMeteoSafetyWeather($gunung);
        $earthquakes = $this->getBmkgEarthquakes();
        $nearbyQuakes = $this->filterNearbyEarthquakes($earthquakes, $gunung, 150);
        $risk = $this->calculateSafetyRisk($weather, $nearbyQuakes);
        $status = in_array($risk['level'], ['siaga', 'awas'], true) ? 'tutup' : 'buka';

        $kondisi = \App\Models\KondisiModel::updateOrCreate(
            ['gunung_id' => $id],
            [
                'suhu_celsius' => $weather['temperature'] ?? null,
                'kecepatan_angin' => $weather['windspeed'] ?? null,
                'cuaca_icon' => $this->getWeatherIcon($weather['weathercode'] ?? null),
                'cuaca_desc' => $this->getWeatherDesc($weather['weathercode'] ?? null),
                'level' => $risk['level'],
                'status' => $status,
                'kondisi' => $risk['summary'],
                'sumber' => 'Open-Meteo, BMKG, Mountrack community reports',
            ]
        );

        return response()->json([
            'success' => true,
            'data' => [
                'gunung' => $gunung->nama_gunung,
                'status' => $kondisi->status,
                'level' => $kondisi->level,
                'weather' => [
                    'temp' => $kondisi->suhu_celsius,
                    'wind' => $kondisi->kecepatan_angin,
                    'icon' => $kondisi->cuaca_icon,
                    'desc' => $kondisi->cuaca_desc,
                    'precipitation_probability' => $weather['precipitation_probability'] ?? null,
                    'precipitation' => $weather['precipitation'] ?? null,
                    'visibility' => $weather['visibility'] ?? null,
                    'source' => 'Open-Meteo',
                ],
                'nearby_earthquakes' => $nearbyQuakes->map(function($q) {
                    return [
                        'place' => $q['place'],
                        'mag' => $q['mag'],
                        'distance_km' => $q['distance_km'],
                        'time' => $q['time'],
                        'source' => 'BMKG',
                    ];
                }),
                'gate' => [
                    'effective_status' => $status,
                    'access' => $risk['access'],
                    'recommendation' => $risk['recommendation'],
                    'reasons' => $risk['reasons'],
                ],
                'sources' => [
                    ['name' => 'Open-Meteo', 'type' => 'weather_forecast', 'freshness' => 'cached 5 minutes'],
                    ['name' => 'BMKG', 'type' => 'earthquake', 'freshness' => 'cached 2 minutes'],
                    ['name' => 'PVMBG/MAGMA', 'type' => 'volcano_status', 'freshness' => 'manual hook until official public API is confirmed'],
                ],
                'generated_at' => now()->toIso8601String(),
            ]
        ]);
    }

    private function getOpenMeteoSafetyWeather($gunung)
    {
        return Cache::remember("safety_weather_gunung_{$gunung->id}", 300, function() use ($gunung) {
            try {
                $response = Http::timeout(8)->retry(1, 250)->get("https://api.open-meteo.com/v1/forecast", [
                    'latitude' => $gunung->latitude,
                    'longitude' => $gunung->longitude,
                    'current_weather' => true,
                    'hourly' => 'precipitation_probability,precipitation,visibility',
                    'forecast_days' => 1,
                    'timezone' => 'Asia/Jakarta',
                ]);

                if (!$response->ok()) return null;

                $json = $response->json();
                $current = $json['current_weather'] ?? [];
                $hourly = $json['hourly'] ?? [];
                $index = 0;

                if (!empty($hourly['time']) && !empty($current['time'])) {
                    $found = array_search($current['time'], $hourly['time'], true);
                    $index = $found === false ? 0 : $found;
                }

                return [
                    'temperature' => $current['temperature'] ?? null,
                    'windspeed' => $current['windspeed'] ?? null,
                    'weathercode' => $current['weathercode'] ?? null,
                    'time' => $current['time'] ?? null,
                    'precipitation_probability' => $hourly['precipitation_probability'][$index] ?? null,
                    'precipitation' => $hourly['precipitation'][$index] ?? null,
                    'visibility' => $hourly['visibility'][$index] ?? null,
                ];
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    private function getBmkgEarthquakes()
    {
        return Cache::remember("bmkg_gempa_terkini", 120, function() {
            try {
                $response = Http::timeout(8)->retry(1, 250)->get("https://data.bmkg.go.id/DataMKG/TEWS/gempaterkini.json");
                if (!$response->ok()) return collect();

                $items = data_get($response->json(), 'Infogempa.gempa', []);
                return collect($items)->map(function($item) {
                    $coords = $this->parseBmkgCoordinates($item);
                    if (!$coords) return null;

                    return [
                        'lat' => $coords[0],
                        'lng' => $coords[1],
                        'mag' => (float)($item['Magnitude'] ?? 0),
                        'depth' => $item['Kedalaman'] ?? null,
                        'place' => $item['Wilayah'] ?? 'Wilayah tidak diketahui',
                        'time' => $item['Jam'] ?? ($item['DateTime'] ?? null),
                    ];
                })->filter()->values();
            } catch (\Exception $e) {
                return collect();
            }
        });
    }

    private function parseBmkgCoordinates(array $item)
    {
        $raw = $item['Coordinates'] ?? $item['coordinates'] ?? null;
        if (is_array($raw) && count($raw) >= 2) {
            return [(float)$raw[0], (float)$raw[1]];
        }
        if (is_string($raw) && str_contains($raw, ',')) {
            [$lat, $lng] = array_map('trim', explode(',', $raw, 2));
            return [(float)$lat, (float)$lng];
        }
        return null;
    }

    private function filterNearbyEarthquakes($earthquakes, $gunung, $radiusKm)
    {
        return collect($earthquakes)->map(function($q) use ($gunung) {
            $q['distance_km'] = round($this->calculateDistance($gunung->latitude, $gunung->longitude, $q['lat'], $q['lng']), 1);
            return $q;
        })->filter(function($q) use ($radiusKm) {
            return $q['distance_km'] <= $radiusKm;
        })->sortBy('distance_km')->values();
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1-$a)));
    }

    private function getWeatherIcon($code) {
        if ($code === null) return 'unknown';
        if ($code <= 3) return 'clear';
        if ($code <= 67) return 'rain';
        if ($code <= 82) return 'heavy-rain';
        return 'storm';
    }

    private function getWeatherDesc($code) {
        if ($code === null) return 'Unknown';
        if ($code == 0) return 'Cerah';
        if ($code <= 3) return 'Berawan';
        if ($code <= 67) return 'Hujan';
        if ($code <= 82) return 'Hujan lebat';
        return 'Badai';
    }

    private function calculateSafetyRisk($weather, $quakes) {
        $level = 'normal';
        $reasons = [];

        $wind = $weather['windspeed'] ?? 0;
        $weatherCode = $weather['weathercode'] ?? 0;
        $rainProbability = $weather['precipitation_probability'] ?? 0;
        $rain = $weather['precipitation'] ?? 0;
        $visibility = $weather['visibility'] ?? null;

        if ($wind >= 70) {
            $level = 'siaga';
            $reasons[] = "Angin sangat kuat {$wind} km/jam";
        } elseif ($wind >= 45) {
            $level = $this->maxSafetyLevel($level, 'waspada');
            $reasons[] = "Angin kuat {$wind} km/jam";
        }

        if ($weatherCode >= 95) {
            $level = 'siaga';
            $reasons[] = 'Indikasi badai/petir dari data cuaca';
        } elseif ($weatherCode >= 80 || $rainProbability >= 80 || $rain >= 10) {
            $level = $this->maxSafetyLevel($level, 'waspada');
            $reasons[] = 'Potensi hujan lebat di sekitar jalur';
        }

        if ($visibility !== null && $visibility < 1000) {
            $level = $this->maxSafetyLevel($level, 'waspada');
            $reasons[] = 'Jarak pandang rendah';
        }

        foreach ($quakes as $quake) {
            if ($quake['mag'] >= 5.5 && $quake['distance_km'] <= 75) {
                $level = 'awas';
                $reasons[] = "Gempa M{$quake['mag']} dalam {$quake['distance_km']} km";
                break;
            }
            if ($quake['mag'] >= 5.0 && $quake['distance_km'] <= 150) {
                $level = $this->maxSafetyLevel($level, 'siaga');
                $reasons[] = "Gempa M{$quake['mag']} dalam {$quake['distance_km']} km";
            }
        }

        if (empty($reasons)) {
            $reasons[] = 'Tidak ada sinyal bahaya mayor dari sumber real-time saat ini';
        }

        $access = match ($level) {
            'awas', 'siaga' => 'closed',
            'waspada' => 'warning',
            default => 'open',
        };

        $recommendation = match ($level) {
            'awas' => 'Tutup pendakian. Hindari puncak, punggungan terbuka, sungai, dan zona rawan.',
            'siaga' => 'Tutup sementara untuk pendaki umum. SAR/admin perlu pantau jalur aktif.',
            'waspada' => 'Buka dengan peringatan. Pendaki wajib cek ulang rute, pos, air, dan cuaca tiap 30-60 menit.',
            default => 'Buka. Tetap aktifkan tracking, offline map, dan check-in pos.',
        };

        return [
            'level' => $level,
            'access' => $access,
            'reasons' => $reasons,
            'recommendation' => $recommendation,
            'summary' => implode('; ', $reasons),
        ];
    }

    private function maxSafetyLevel($current, $candidate) {
        $rank = ['normal' => 0, 'waspada' => 1, 'siaga' => 2, 'awas' => 3];
        return ($rank[$candidate] ?? 0) > ($rank[$current] ?? 0) ? $candidate : $current;
    }

    /**
     * Urutkan pos sepanjang jalur GPX dan hitung estimasi antar-pos jika belum diisi admin.
     */
    private function buildCheckpointPayload($checkpoints, $pathJson): array
    {
        $ordered = $this->orderCheckpointsAlongPath($checkpoints, $pathJson);
        $payload = [];

        foreach ($ordered as $index => $cp) {
            $next = $ordered[$index + 1] ?? null;
            $estimasi = $cp->estimasi_menit;
            $jarak = $cp->jarak_meter;

            if ($next && ($estimasi === null || $jarak === null)) {
                $computed = $this->segmentMetricsBetween($cp, $next, $pathJson);
                $estimasi = $estimasi ?? $computed['minutes'];
                $jarak = $jarak ?? $computed['meters'];
            }

            $fotoUrl = null;
            if (!empty($cp->foto)) {
                $fotoUrl = str_starts_with($cp->foto, 'http')
                    ? $cp->foto
                    : asset('storage/' . ltrim($cp->foto, '/'));
            }

            $payload[] = [
                'id' => $cp->id,
                'name' => $cp->nama_checkpoint,
                'lat' => (double) $cp->latitude,
                'lng' => (double) $cp->longitude,
                'altitude' => $cp->altitude,
                'type' => $cp->type,
                'urutan' => $index + 1,
                'foto' => $fotoUrl,
                'estimasi_menit' => $estimasi,
                'jarak_meter' => $jarak,
                'description' => $cp->description,
            ];
        }

        return $payload;
    }

    private function orderCheckpointsAlongPath($checkpoints, $pathJson)
    {
        $path = $this->parsePathCoordinates($pathJson);
        if (empty($path)) {
            return $checkpoints->sortBy('urutan')->values()->all();
        }

        $scored = [];
        foreach ($checkpoints as $cp) {
            $nearestIdx = $this->nearestPathIndex($path, (float) $cp->latitude, (float) $cp->longitude);
            $scored[] = ['cp' => $cp, 'idx' => $nearestIdx];
        }

        usort($scored, fn ($a, $b) => $a['idx'] <=> $b['idx']);
        return array_map(fn ($row) => $row['cp'], $scored);
    }

    private function segmentMetricsBetween($from, $to, $pathJson): array
    {
        $straightM = $this->haversineMeters(
            (float) $from->latitude,
            (float) $from->longitude,
            (float) $to->latitude,
            (float) $to->longitude
        );

        $path = $this->parsePathCoordinates($pathJson);
        if (!empty($path)) {
            $startIdx = $this->nearestPathIndex($path, (float) $from->latitude, (float) $from->longitude);
            $endIdx = $this->nearestPathIndex($path, (float) $to->latitude, (float) $to->longitude);
            if ($endIdx > $startIdx) {
                $pathM = 0.0;
                for ($i = $startIdx; $i < $endIdx; $i++) {
                    $pathM += $this->haversineMeters($path[$i][0], $path[$i][1], $path[$i + 1][0], $path[$i + 1][1]);
                }
                $straightM = max($straightM, $pathM);
            }
        }

        $minutes = (int) max(1, round(($straightM / 1000) / 3.0 * 60)); // 3 km/jam
        return ['meters' => (int) round($straightM), 'minutes' => $minutes];
    }

    private function parsePathCoordinates($pathJson): array
    {
        if (empty($pathJson)) {
            return [];
        }
        $decoded = is_string($pathJson) ? json_decode($pathJson, true) : json_decode(json_encode($pathJson), true);
        if (!is_array($decoded)) {
            return [];
        }

        $coords = $decoded['coordinates'] ?? ($decoded['features'][0]['geometry']['coordinates'] ?? null);
        if (!is_array($coords)) {
            return [];
        }

        $points = [];
        foreach ($coords as $pt) {
            if (!is_array($pt) || count($pt) < 2) {
                continue;
            }
            // GeoJSON: [lng, lat]
            $points[] = [(float) $pt[1], (float) $pt[0]];
        }
        return $points;
    }

    private function nearestPathIndex(array $path, float $lat, float $lng): int
    {
        $best = 0;
        $bestDist = PHP_FLOAT_MAX;
        foreach ($path as $i => $pt) {
            $d = $this->haversineMeters($pt[0], $pt[1], $lat, $lng);
            if ($d < $bestDist) {
                $bestDist = $d;
                $best = $i;
            }
        }
        return $best;
    }

    private function haversineMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earth = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return 2 * $earth * asin(min(1, sqrt($a)));
    }
}
