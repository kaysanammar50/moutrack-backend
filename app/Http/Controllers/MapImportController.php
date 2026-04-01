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
        ]);

        $jalur = JalurModel::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $user->gunung_id != $jalur->gunung_id) {
            abort(403, 'Akses ditolak.');
        }

        CheckpointModel::create([
            'jalur_id' => $id,
            'nama_checkpoint' => $request->name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'altitude' => $request->altitude,
            'type' => $request->type,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Checkpoint berhasil ditambahkan.');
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
