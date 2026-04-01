<?php

namespace App\Http\Controllers;

use App\Models\JalurModel;
use Illuminate\Http\Request;

class ApiJalurController extends Controller
{
    /**
     * JALUR PER GUNUNG - Tampilkan semua jalur di satu gunung
     * GET /api/gunung/{gunung_id}/jalur
     */
    public function byGunung($gunung_id)
    {
        $jalurs = JalurModel::where('gunung_id', $gunung_id)
            ->with('gunung')
            ->get();

        if ($jalurs->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada jalur untuk gunung ini'
            ], 404);
        }

        $data = $jalurs->map(function ($jalur) {
            return [
                'id' => $jalur->id,
                'nama_jalur' => $jalur->nama_jalur,
                'estimasi_waktu' => $jalur->estimasi_waktu,
                'tingkat_kesulitan' => $jalur->tingkat_kesulitan,
                'deskripsi' => $jalur->deskripsi,
                'foto_peta' => $jalur->foto_peta_url, // URL lengkap foto peta
                'created_at' => $jalur->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data jalur berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * DETAIL JALUR - Detail satu jalur
     * GET /api/jalur/{id}
     * 
     * Include: info gunung, kondisi jalur
     */
    public function show($id)
    {
        $jalur = JalurModel::with(['gunung', 'kondisis'])->find($id);

        if (!$jalur) {
            return response()->json([
                'success' => false,
                'message' => 'Jalur tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail jalur berhasil diambil',
            'data' => [
                'id' => $jalur->id,
                'nama_jalur' => $jalur->nama_jalur,
                'estimasi_waktu' => $jalur->estimasi_waktu,
                'tingkat_kesulitan' => $jalur->tingkat_kesulitan,
                'deskripsi' => $jalur->deskripsi,
                'foto_peta' => $jalur->foto_peta_url,
                
                // Info gunung
                'gunung' => [
                    'id' => $jalur->gunung->id,
                    'nama_gunung' => $jalur->gunung->nama_gunung,
                    'tinggi_mdpl' => $jalur->gunung->tinggi_mdpl,
                    'lokasi' => $jalur->gunung->lokasi,
                ],

                // Kondisi jalur (termasuk sumber air di jalur ini)
                'kondisi' => $jalur->kondisis->map(function ($kondisi) {
                    return [
                        'id' => $kondisi->id,
                        'kondisi' => $kondisi->kondisi,
                        'sumber' => $kondisi->sumber, // Info sumber air
                        'updated_at' => $kondisi->updated_at->format('Y-m-d H:i:s'),
                    ];
                }),

                'created_at' => $jalur->created_at->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }
}