<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EdukasiModel;
use App\Models\GunungModel;
class EdukasiController extends Controller
{
    // tampilkan semua data edukasis
    public function index()
    {
        $edukasis = EdukasiModel::with('gunung')->paginate(10);
        return view('edukasi.index', compact('edukasis'));
    }

    // tampilkan form create edukasis
    public function create()
    {
        $gunungs = GunungModel::all(); // biar bisa pilih gunungnya
        return view('edukasi.create', compact('gunungs'));
    }

    // simpan data barupublic function store(Request $request)
public function store(Request $request)
{
    $request->validate([
        'gunung_id' => 'required|exists:gunungs,id',
        'judul' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'kategori' => 'required|string',
        'sumber' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        'link_video' => 'nullable|string',
    ]);
       $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto_gunung', 'public');
        }

    $edukasis = EdukasiModel::create([
    'gunung_id' => $request->gunung_id,
    'judul' => $request->judul,
    'deskripsi' => $request->deskripsi,
    'kategori' => $request->kategori,
    'sumber' => $request->sumber,
    'foto' => $fotoPath,
    'link_video' => $request->link_video,
    ]);
         // 🔔 Notifikasi otomatis
        \App\Models\NotifikasiModel::create([
            'judul'   => 'Edukais Baru Ditambahkan',
            'isi'     => 'Data edukasi "' . $edukasis->judul . '" berhasil ditambahkan.',
            'dibaca'  => 0,
            'gunung_id' => $edukasis->gunung_id,
        ]);

    return redirect('/edukasi')->with('success', 'Edukasi berhasil ditambahkan!');
}


    // tampilkan detail 1 edukasis
    public function show($id)
    {
        $edukasis = EdukasiModel ::with('gunung')->findOrFail($id);
        return view('edukasi.show', compact('edukasis'));
    }

    // tampilkan form edit
   // buka form edit
public function edit($id)
{
    $edukasis = EdukasiModel ::findOrFail($id); // cari edukasis berdasarkan ID
    $gunungs = GunungModel::all(); // buat dropdown gunungs
    return view('edukasi.edit', compact('edukasis', 'gunungs'));
}

// proses update
public function update(Request $request, $id)
{
    $edukasis = EdukasiModel ::findOrFail($id);

    $request->validate([
        'gunung_id' => 'required|exists:gunungs,id',
        'judul' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'kategori' => 'required|string',
        'sumber' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        'link_video' => 'nullable|string',
    ]);

    $fotoPath = $edukasis->foto;
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('foto_gunung', 'public');
    }

    $edukasis->update([
        'gunung_id' => $request->gunung_id,
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'kategori' => $request->kategori,
        'sumber' => $request->sumber,
        'foto' => $fotoPath,
        'link_video' => $request->link_video,
    ]);

    return redirect('/edukasi')->with('success', 'Data edukasis berhasil diperbarui!');
}


    // hapus data edukasis
    public function destroy($id)
    {
        $edukasis = EdukasiModel ::findOrFail($id);
        $edukasis->delete();

        return redirect('/edukasi')->with('success', 'edukasi berhasil dihapus!');
    }
}
