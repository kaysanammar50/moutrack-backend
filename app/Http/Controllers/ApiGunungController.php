<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GunungModel;
use App\Models\AturanModel;
use App\Models\KondisiModel;
use App\Models\PhotoModel;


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
        // 🛡️ FIX: Eager load jalurs untuk hindari N+1 query
        $query = GunungModel::with('jalurs');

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

        // Limit
        if ($request->has('limit')) {
            $query->limit($request->limit);
        }

        $gunungs = $query->get();

        // 🛡️ FIX: Batch query trending data (1 query total, bukan N query)
        $gunungIds = $gunungs->pluck('id');
        $trendingData = \App\Models\SignalPoint::whereIn('gunung_id', $gunungIds)
            ->where('created_at', '>=', now()->subDay())
            ->selectRaw('gunung_id, COUNT(DISTINCT user_id) as active_count')
            ->groupBy('gunung_id')
            ->pluck('active_count', 'gunung_id');

        // Format response
        $data = $gunungs->map(function ($gunung) use ($request, $trendingData) {
            // Ambil kesulitan dari jalur pertama (sudah eager loaded)
            $firstJalur = $gunung->jalurs->first();
            $difficulty = $firstJalur ? $firstJalur->tingkat_kesulitan : 'Moderate';

            $activeHikers = $trendingData[$gunung->id] ?? 0;
            $isTrending = $activeHikers >= 5;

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
                'is_trending' => $isTrending,
                'active_hikers' => $activeHikers,
                'created_at' => $gunung->created_at->format('Y-m-d H:i:s'),
                'is_favorited' => $request->user() 
                    ? $gunung->isFavoritedBy($request->user()->id_user) 
                    : false,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data gunung berhasil diambil',
            'data' => $data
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
            'kondisis.jalur'
        ])->find($id);

        if (!$gunung) {
            return response()->json([
                'success' => false,
                'message' => 'Gunung tidak ditemukan'
            ], 404);
        }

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
                
                // Jalur-jalur pendakian
                'jalur' => $gunung->jalurs->map(function ($jalur) {
                    return [
                        'id' => $jalur->id,
                        'nama_jalur' => $jalur->nama_jalur,
                        'estimasi_waktu' => $jalur->estimasi_waktu,
                        'tingkat_kesulitan' => $jalur->tingkat_kesulitan,
                        'deskripsi' => substr($jalur->deskripsi, 0, 100) . '...',
                        'foto_peta' => $jalur->foto_peta_url, // URL peta jalur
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
            return [
                'id' => $gunung->id,
                'nama_gunung' => $gunung->nama_gunung,
                'tinggi_mdpl' => $gunung->tinggi_mdpl,
                'lokasi' => $gunung->lokasi,
                'foto' => $gunung->foto_url,
                'rating_avg' => (float) $gunung->rating_avg,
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

            return [
                'id' => $gunung->id,
                'nama_gunung' => $gunung->nama_gunung,
                'tinggi_mdpl' => $gunung->tinggi_mdpl,
                'lokasi' => $gunung->lokasi,
                'foto' => $gunung->foto_url,
                'rating_avg' => (float) $gunung->rating_avg,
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
        $jalur = \App\Models\JalurModel::with('checkpoints')->find($jalur_id);

        if (!$jalur) {
            return response()->json([
                'success' => false,
                'message' => 'Jalur tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data peta berhasil diambil',
            'data' => [
                'jalur_id' => $jalur->id,
                'nama_jalur' => $jalur->nama_jalur,
                'path_json' => $jalur->path_json, // Full GeoJSON string
                'checkpoints' => $jalur->checkpoints->map(function($cp) {
                    return [
                        'id' => $cp->id,
                        'name' => $cp->nama_checkpoint,
                        'lat' => (double)$cp->latitude,
                        'lng' => (double)$cp->longitude,
                        'altitude' => $cp->altitude,
                        'type' => $cp->type,
                        'description' => $cp->description
                    ];
                })
            ]
        ], 200);
    }
}

