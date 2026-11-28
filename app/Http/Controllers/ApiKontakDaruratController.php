<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KontakDaruratModel;

class ApiKontakDaruratController extends Controller
{
    // List semua kontak darurat
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data kontak darurat berhasil diambil',
            'data' => KontakDaruratModel::with('gunung')->get()
        ]);
    }

    // Kontak darurat per gunung
    public function byGunung($gunung_id)
    {
        $kontak = KontakDaruratModel::where('gunung_id', $gunung_id)->get();
        return response()->json([
            'success' => true,
            'message' => 'Data kontak darurat berhasil diambil',
            'data' => $kontak
        ]);
    }

    // Tambah kontak darurat
    public function store(Request $request)
    {
        $data = $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'nama_pos' => 'required|string|max:255',
            'no_telp' => 'required|string|max:50',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $kontak = KontakDaruratModel::create($data);
        return response()->json($kontak, 201);
    }

    // Detail satu kontak
    public function show($id)
    {
        return response()->json(KontakDaruratModel::findOrFail($id));
    }

    // Update kontak darurat
    public function update(Request $request, $id)
    {
        $kontak = KontakDaruratModel::findOrFail($id);

        $data = $request->validate([
            'nama_pos' => 'sometimes|string|max:255',
            'no_telp' => 'sometimes|string|max:50',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $kontak->update($data);

        return response()->json($kontak);
    }

    // Hapus kontak darurat
    public function destroy($id)
    {
        $kontak = KontakDaruratModel::findOrFail($id);
        $kontak->delete();

        return response()->json(null, 204);
    }
}
