<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KontakDaruratModel;
use App\Models\GunungModel;

class KontakDaruratController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = KontakDaruratModel::with('gunung');

        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $query->where('gunung_id', $user->gunung_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $kontaks = $query->latest()->paginate(10);
        return view('kontak.index', compact('kontaks'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $gunungs = GunungModel::where('id', $user->gunung_id)->get();
            } else {
                return redirect('/kontak')->with('error', 'Anda harus ditugaskan ke gunung terlebih dahulu.');
            }
        } else {
            $gunungs = GunungModel::all();
        }
        return view('kontak.create', compact('gunungs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'nama_pos' => 'required|string|max:255',
            'no_telp' => 'required|string|max:50',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        KontakDaruratModel::create($request->all());

        return redirect('/kontak')->with('success', 'Kontak Darurat berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kontak = KontakDaruratModel::findOrFail($id);
        $gunungs = GunungModel::all();
        return view('kontak.edit', compact('kontak', 'gunungs'));
    }

    public function update(Request $request, $id)
    {
        $kontak = KontakDaruratModel::findOrFail($id);

        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'nama_pos' => 'required|string|max:255',
            'no_telp' => 'required|string|max:50',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $kontak->update($request->all());

        return redirect('/kontak')->with('success', 'Kontak Darurat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kontak = KontakDaruratModel::findOrFail($id);
        $kontak->delete();

        return redirect('/kontak')->with('success', 'Kontak Darurat berhasil dihapus!');
    }
}
