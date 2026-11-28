<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JalurModel;
use App\Models\CheckpointModel;
use Illuminate\Support\Facades\Auth;

class MapImportController extends Controller
{
    /**
     * Tampilkan halaman manajemen checkpoint per jalur
     */
    public function manageCheckpoints($id)
    {
        $user = Auth::user();
        $jalur = JalurModel::with(['checkpoints', 'gunung'])->findOrFail($id);

        // Security check
        if ($user->role !== 'admin' && $user->gunung_id != $jalur->gunung_id) {
            abort(403, 'Akses ditolak.');
        }

        return view('jalur.checkpoints', compact('jalur'));
    }

    /**
     * Simpan checkpoint baru
     */
    public function storeCheckpoint(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'altitude' => 'nullable|integer',
            'type' => 'required|string',
            'description' => 'nullable|string',
            'foto' => 'nullable|image|max:5120',
            'urutan' => 'nullable|integer|min:0',
            'estimasi_menit' => 'nullable|integer|min:0',
            'jarak_meter' => 'nullable|integer|min:0',
        ]);

        $jalur = JalurModel::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $user->gunung_id != $jalur->gunung_id) {
            abort(403, 'Akses ditolak.');
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('checkpoint_foto', 'public');
        }

        CheckpointModel::create([
            'jalur_id' => $id,
            'nama_checkpoint' => $request->name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'altitude' => $request->altitude,
            'type' => $request->type,
            'description' => $request->description,
            'foto' => $fotoPath,
            'urutan' => $request->input('urutan', 0),
            'estimasi_menit' => $request->estimasi_menit,
            'jarak_meter' => $request->jarak_meter,
        ]);

        return back()->with('success', 'Checkpoint berhasil ditambahkan.');
    }

    /**
     * Update foto / metadata checkpoint
     */
    public function updateCheckpoint(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'foto' => 'nullable|image|max:5120',
            'urutan' => 'nullable|integer|min:0',
            'estimasi_menit' => 'nullable|integer|min:0',
            'jarak_meter' => 'nullable|integer|min:0',
        ]);

        $checkpoint = CheckpointModel::findOrFail($id);
        $jalur = JalurModel::findOrFail($checkpoint->jalur_id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $user->gunung_id != $jalur->gunung_id) {
            abort(403, 'Akses ditolak.');
        }

        if ($request->filled('name')) {
            $checkpoint->nama_checkpoint = $request->name;
        }
        if ($request->has('description')) {
            $checkpoint->description = $request->description;
        }
        if ($request->filled('urutan')) {
            $checkpoint->urutan = $request->urutan;
        }
        if ($request->filled('estimasi_menit')) {
            $checkpoint->estimasi_menit = $request->estimasi_menit;
        }
        if ($request->filled('jarak_meter')) {
            $checkpoint->jarak_meter = $request->jarak_meter;
        }
        if ($request->hasFile('foto')) {
            $checkpoint->foto = $request->file('foto')->store('checkpoint_foto', 'public');
        }
        $checkpoint->save();

        return back()->with('success', 'Checkpoint berhasil diperbarui.');
    }

    /**
     * Hapus checkpoint
     */
    public function destroyCheckpoint($id)
    {
        $checkpoint = CheckpointModel::findOrFail($id);
        $jalur = JalurModel::findOrFail($checkpoint->jalur_id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $user->gunung_id != $jalur->gunung_id) {
            abort(403, 'Akses ditolak.');
        }

        $checkpoint->delete();
        return back()->with('success', 'Checkpoint berhasil dihapus.');
    }
}
