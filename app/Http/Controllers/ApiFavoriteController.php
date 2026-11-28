<?php

namespace App\Http\Controllers;

use App\Models\FavoriteModel;
use App\Models\GunungModel;
use App\Models\ClimbingHistoryModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * ============================================
 * FAVORITE CONTROLLER (SIMPLE - NO ACHIEVEMENT)
 * ============================================
 * 
 * FITUR:
 * - List favorites (with filter: planning/completed)
 * - Add favorite (with status: planning/completed)
 * - Update status (planning → completed)
 * - Remove favorite
 */
class ApiFavoriteController extends Controller
{
    /**
     * LIST FAVORIT USER
     * GET /api/favorit
     * Header: Authorization: Bearer {token}
     * 
     * Query params (optional):
     * ?status=planning  → Hanya gunung yang planning
     * ?status=completed → Hanya gunung yang udah didaki
     * 
     * RESPONSE:
     * {
     *   "success": true,
     *   "message": "Data favorit berhasil diambil",
     *   "data": [...],
     *   "stats": {
     *     "total": 15,
     *     "planning": 8,
     *     "completed": 7
     *   }
     * }
     */
    public function index(Request $request)
    {
        $favorites = FavoriteModel::where('id_user', $request->user()->id_user)
            ->with('gunung')
            ->orderBy('created_at', 'desc')
            ->get();

        // Format data
        $data = $favorites->map(function ($favorite) {
            if (!$favorite->gunung) return null;

            return [
                'id'    => $favorite->id_favorite,
                'gunung' => [
                    'id'            => $favorite->gunung->id,
                    'nama_gunung'   => $favorite->gunung->nama_gunung,
                    'tinggi_mdpl'   => $favorite->gunung->tinggi_mdpl,
                    'lokasi'        => $favorite->gunung->lokasi,
                    'foto'          => $favorite->gunung->foto_url,
                    'rating_avg'    => (float) $favorite->gunung->rating_avg,
                    'total_reviews' => $favorite->gunung->total_reviews,
                ],
                'created_at' => $favorite->created_at->format('Y-m-d H:i:s'),
            ];
        })->filter()->values();

        return response()->json([
            'success' => true,
            'message' => 'Data favorit berhasil diambil',
            'data'    => $data,
            'count'   => $data->count()
        ], 200);
    }

    /**
     * TAMBAH FAVORIT
     * POST /api/favorit
     * Header: Authorization: Bearer {token}
     * Body: { "gunung_id": 1 }
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'gunung_id' => 'required|exists:gunungs,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek apakah sudah difavoritkan sebelumnya
        $exists = FavoriteModel::where('id_user', $request->user()->id_user)
            ->where('gunung_id', $request->gunung_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Gunung sudah ada di favorit Anda'
            ], 400);
        }

        // Tambah favorit (Sederhana: Tanpa status/notes/date)
        $favorite = FavoriteModel::create([
            'id_user' => $request->user()->id_user,
            'gunung_id' => $request->gunung_id,
            'status' => 'planning', // Default tetap planning untuk integritas DB
        ]);

        // Ambil data gunung
        $gunung = GunungModel::find($request->gunung_id);

        return response()->json([
            'success' => true,
            'message' => 'Gunung berhasil ditambahkan ke favorit',
            'data' => [
                'id' => $favorite->id_favorite,
                'gunung' => [
                    'id' => $gunung->id,
                    'nama_gunung' => $gunung->nama_gunung,
                    'tinggi_mdpl' => $gunung->tinggi_mdpl,
                    'lokasi' => $gunung->lokasi,
                    'foto' => $gunung->foto_url,
                ],
                'created_at' => $favorite->created_at->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * HAPUS DARI FAVORIT
     * DELETE /api/favorit/{gunung_id}
     */
    public function destroy(Request $request, $gunung_id)
    {        $favorite = FavoriteModel::where('id_user', $request->user()->id_user)
            ->where('gunung_id', $gunung_id)
            ->first();

        if (!$favorite) {
            return response()->json([
                'success' => false,
                'message' => 'Gunung tidak ada di favorit Anda'
            ], 404);
        }

        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil menghapus dari favorit'
        ], 200);
    }
}