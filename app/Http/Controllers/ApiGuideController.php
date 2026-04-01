<?php

namespace App\Http\Controllers;

use App\Models\GuidesModel;
use Illuminate\Http\Request;

class ApiGuideController extends Controller
{
    /**
     * GUIDE PER GUNUNG - Tampilkan guide/porter di satu gunung
     * GET /api/gunung/{gunung_id}/guide
     * 
     * Optional query params:
     * ?sort=rating_desc   → Urutkan by rating tertinggi
     * ?min_rating=4       → Filter guide dengan rating minimal 4
     */
    public function byGunung($gunung_id, Request $request)
    {
        $query = GuidesModel::where('gunung_id', $gunung_id)
            ->with('gunung');

        // Filter by minimum rating
        if ($request->has('min_rating')) {
            $query->where('rating', '>=', $request->min_rating);
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'rating_desc':
                    $query->orderBy('rating', 'desc');
                    break;
                case 'rating_asc':
                    $query->orderBy('rating', 'asc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('rating', 'desc'); // Default urutkan rating tertinggi
        }

        $guides = $query->get();

        if ($guides->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada guide untuk gunung ini'
            ], 404);
        }

        $data = $guides->map(function ($guide) {
            return [
                'id' => $guide->id,
                'nama_guide' => $guide->nama_guide,
                'kontak' => $guide->kontak,
                'bahasa_dikuasai' => $guide->bahasa_dikuasai,
                'pengalaman' => $guide->pengalaman,
                'rating' => (float) $guide->rating,
                'created_at' => $guide->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data guide berhasil diambil',
            'data' => $data
        ], 200);
    }
}