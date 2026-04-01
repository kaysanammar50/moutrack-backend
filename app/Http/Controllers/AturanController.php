<?php

namespace App\Http\Controllers;

use App\Models\AturanModel; // model aturan_gunung
use App\Models\GunungModel; // model gunung
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AturanController extends Controller
{
    // READ - tampilkan semua data aturan
    public function index()
    {
        $user = Auth::user();
        $query = AturanModel::with('gunung');

        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $query->where('gunung_id', $user->gunung_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $aturans = $query->paginate(10);
        return view('aturan.index', compact('aturans'));
    }

    // CREATE - tampilkan form tambah
    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $gunungs = GunungModel::where('id', $user->gunung_id)->get();
            } else {
                return redirect('/aturan')->with('error', 'Anda harus ditugaskan ke gunung terlebih dahulu.');
            }
        } else {
            $gunungs = GunungModel::all();
        }
        return view('aturan.create', compact('gunungs'));
    }

    // STORE - simpan data baru
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        if (!$user || $user->role != 'admin') {
            abort(403, 'Akses ditolak');
        }

        $request->validate([
           'gunung_id' => 'required|exists:gunungs,id',
            'aturan'       => 'required|string',
            'persyaratan'  => 'nullable|string',
            'biaya'        => 'nullable|integer',
        ]);

        AturanModel::create([
            'gunung_id'    => $request->gunung_id,
            'aturan'       => $request->aturan,
            'persyaratan'  => $request->persyaratan,
            'biaya'        => $request->biaya,
        ]);

        return redirect('/aturan')->with('success', 'Data aturan berhasil ditambahkan');
    }

    // EDIT - tampilkan form edit
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        if (!$user || $user->role != 'admin') {
            abort(403, 'Akses ditolak');
        }

        $aturans = AturanModel::findOrFail($id);
        $gunungs = GunungModel::all(); // buat dropdown gunungs
    return view('aturan.edit', compact('aturans', 'gunungs'));
    }

    // UPDATE - simpan perubahan
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        if (!$user || $user->role != 'admin') {
            abort(403, 'Akses ditolak');
        }

        $aturans = AturanModel::findOrFail($id);

        $aturans->update([
            'gunung_id'    => $request->gunung_id,
            'aturan'       => $request->aturan,
            'persyaratan'  => $request->persyaratan,
            'biaya'        => $request->biaya,
        ]);

        return redirect('/aturan')->with('success', 'Data aturan berhasil diupdate');
    }

    // DELETE - hapus data
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        if (!$user || $user->role != 'admin') {
            abort(403, 'Akses ditolak');
        }

        $aturans = AturanModel::findOrFail($id);
        $aturans->delete();

        return redirect('/aturan')->with('success', 'Data aturan berhasil dihapus');
    }

    // SHOW - tampilkan detail aturan
    public function show($id)
    {
        $aturans = AturanModel::with('gunung')->findOrFail($id); 
        // asumsi ada relasi: AturanModel -> GunungModel (belongsTo)
        return view('aturan.show', compact('aturans'));
    }
}
