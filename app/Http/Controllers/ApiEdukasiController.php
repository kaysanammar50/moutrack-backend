<?php

namespace App\Http\Controllers;

use App\Models\EdukasiModel;
use Illuminate\Http\Request;

class ApiEdukasiController extends Controller
{
    /**
     * LIST SEMUA EDUKASI
     * GET /api/edukasi
     * 
     * Response: Semua konten edukasi (video YT, tutorial, doa, mitos)
     */
    public function index()
    {
        $edukasis = EdukasiModel::with('gunung')
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $edukasis->map(function ($edukasi) {
            return [
                'id' => $edukasi->id,
                'judul' => $edukasi->judul,
                'deskripsi' => $edukasi->deskripsi,
                'kategori' => $edukasi->kategori, // ibadah, adab, kebersihan, survival, mitos
                'foto' => $edukasi->foto, // URL foto
                'link_video' => $edukasi->link_video, // Link YouTube
                'sumber' => $edukasi->sumber,
                'gunung' => $edukasi->gunung ? [
                    'id' => $edukasi->gunung->id,
                    'nama_gunung' => $edukasi->gunung->nama_gunung,
                ] : null,
                'created_at' => $edukasi->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data edukasi berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * EDUKASI PER GUNUNG
     * GET /api/gunung/{gunung_id}/edukasi
     * 
     * Response: Edukasi khusus untuk gunung tertentu
     */
    public function byGunung($gunung_id)
    {
        $edukasis = EdukasiModel::where('gunung_id', $gunung_id)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($edukasis->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada edukasi untuk gunung ini'
            ], 404);
        }

        $data = $edukasis->map(function ($edukasi) {
            return [
                'id' => $edukasi->id,
                'judul' => $edukasi->judul,
                'deskripsi' => $edukasi->deskripsi,
                'kategori' => $edukasi->kategori,
                'foto' => $edukasi->foto,
                'link_video' => $edukasi->link_video,
                'sumber' => $edukasi->sumber,
                'created_at' => $edukasi->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data edukasi berhasil diambil',
            'data' => $data
        ], 200);
    }

    /**
     * EDUKASI BY KATEGORI
     * GET /api/edukasi/kategori/{kategori}
     * 
     * Kategori: ibadah, adab, kebersihan, survival, mitos
     * Response: Filter edukasi berdasarkan kategori
     */
    public function byKategori($kategori)
    {
        // Validasi kategori
        $validKategori = ['ibadah', 'adab', 'kebersihan', 'survival', 'mitos'];
        
        if (!in_array($kategori, $validKategori)) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak valid. Kategori yang tersedia: ' . implode(', ', $validKategori)
            ], 400);
        }

        $edukasis = EdukasiModel::where('kategori', $kategori)
            ->with('gunung')
            ->orderBy('created_at', 'desc')
            ->get();

        if ($edukasis->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => "Tidak ada edukasi dengan kategori {$kategori}"
            ], 404);
        }

        $data = $edukasis->map(function ($edukasi) {
            return [
                'id' => $edukasi->id,
                'judul' => $edukasi->judul,
                'deskripsi' => $edukasi->deskripsi,
                'kategori' => $edukasi->kategori,
                'foto' => $edukasi->foto,
                'link_video' => $edukasi->link_video,
                'sumber' => $edukasi->sumber,
                'gunung' => $edukasi->gunung ? [
                    'id' => $edukasi->gunung->id,
                    'nama_gunung' => $edukasi->gunung->nama_gunung,
                ] : null,
                'created_at' => $edukasi->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => "Data edukasi kategori {$kategori} berhasil diambil",
            'data' => $data
        ], 200);
    }
}