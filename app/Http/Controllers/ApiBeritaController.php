<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NotifikasiModel;
use Carbon\Carbon;

class ApiBeritaController extends Controller
{
    public function index(Request $request)
    {
        // Eager load gunung relationship and order by latest
        $query = NotifikasiModel::with('gunung')->latest();

        // Filter by gunung_id if provided
        if ($request->has('gunung_id')) {
            $query->where('gunung_id', $request->gunung_id);
        }

        $berita = $query->get();

        // Transform data for API
        $data = $berita->map(function($item) {
            return [
                'id' => $item->id,
                'judul' => $item->judul,
                'isi' => $item->isi,
                'type' => $item->type ?? 'info',
                'gunung_nama' => $item->gunung ? $item->gunung->nama_gunung : 'Umum',
                'created_at' => $item->created_at->format('d M Y, H:i'),
                'time_ago' => $item->created_at->diffForHumans()
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
