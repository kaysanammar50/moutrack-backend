<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WaterSource;
use Illuminate\Support\Facades\Storage;

class ApiWaterSourceController extends Controller
{
    /**
     * Get verified water sources for a mountain
     */
    public function index($gunung_id)
    {
        $sources = WaterSource::where('gunung_id', $gunung_id)
            ->where('is_verified', true)
            ->with('user:id_user,name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Verified water sources loaded.',
            'data' => $sources
        ]);
    }

    /**
     * Report a new water source
     */
    public function store(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'nama_lokasi' => 'required|string|max:100',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'status' => 'required|in:melimpah,kecil,kering',
            'foto' => 'nullable|image|max:2048'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('water_sources', 'public');
        }

        $source = WaterSource::create([
            'gunung_id' => $request->gunung_id,
            'jalur_id' => $request->jalur_id,
            'user_id' => auth()->user()->id_user, // 🛡️ FIX: pakai id_user (PK custom)
            'nama_lokasi' => $request->nama_lokasi,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => $request->status,
            'foto' => $fotoPath,
            'is_verified' => false // Wait for admin verification
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan mata air berhasil dikirim dan menunggu verifikasi.',
            'data' => $source
        ], 201);
    }
}
