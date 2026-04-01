<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use App\Models\NotifikasiModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  

   // Untuk cek siapa user login

class GunungController extends Controller
{
    // ===============================
    // 🟢 INDEX (READ)
    // ===============================
    // Menampilkan semua data gunung dengan fitur Search, Sort, dan Filter
    
  public function index(Request $request)
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    $user = Auth::user();
    if (!$user || !in_array($user->role, ['admin', 'officer', 'sar'])) {
        abort(403, 'Akses ditolak');
    }

    $query = GunungModel::query();

    // 🚩 Filter by assigned mountain if not admin
    if ($user->role !== 'admin') {
        if ($user->gunung_id) {
            $query->where('id', $user->gunung_id);
        } else {
            // Jika officer/sar tapi belum ditugaskan gunung, kosongkan list
            $query->whereRaw('1 = 0');
        }
    }

    // 🔍 Filter pencarian nama atau lokasi
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nama_gunung', 'like', '%' . $search . '%')
              ->orWhere('lokasi', 'like', '%' . $search . '%');
        });
    }

    // ↕️ Filter urutan
    if ($request->has('sort')) {
        switch ($request->sort) {
            case 'nama_asc':
                $query->orderBy('nama_gunung', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama_gunung', 'desc');
                break;
            case 'tinggi_asc':
                $query->orderBy('tinggi_mdpl', 'asc');
                break;
            case 'tinggi_desc':
                $query->orderBy('tinggi_mdpl', 'desc');
                break;
        }
    }

    $gunungs = $query->paginate(10);

    return view('gunung.index', compact('gunungs'));
}

    // ===============================
    // 🟡 CREATE (TAMPILKAN FORM TAMBAH)
    // ===============================
    public function create()
    {
        return view('gunung.create');
    }

    // ===============================
    // 🟢 STORE (SIMPAN DATA BARU)
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required',
            'deskripsi' => 'required',
            'lokasi'    => 'required',
            'tinggi'    => 'required|integer',
            'foto'      => 'image|mimes:jpg,png,jpeg|max:2048',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        // 📸 Simpan foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto_gunung', 'public');
        }

        // 💾 Simpan data gunung
        $gunung = GunungModel::create([
            'nama_gunung' => $request->nama,
            'tinggi_mdpl' => $request->tinggi,
            'lokasi'      => $request->lokasi,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $fotoPath,
            'status'      => $request->status ?? 'buka', // Default buka
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
        ]);
    

        // 🔔 Notifikasi otomatis
        NotifikasiModel::create([
            'judul'   => 'Gunung Baru Ditambahkan',
            'isi'     => 'Data gunung "' . $gunung->nama_gunung . '" berhasil ditambahkan.',
            'dibaca'  => 0,
            'user_id' => Auth::id(),
        ]);

        return redirect('/gunung')->with('success', 'Data gunung berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = Auth::user();
        $gunungs = GunungModel::findOrFail($id);

        // Security check for regional access
        if ($user->role !== 'admin' && $user->gunung_id != $gunungs->id) {
            abort(403, 'Akses ditolak (Bukan wilayah tugas Anda).');
        }

        return view('gunung.edit', compact('gunungs'));
    }

    // ===============================
    // 🔵 UPDATE (SIMPAN PERUBAHAN)
    // ===============================
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $gunungs = GunungModel::findOrFail($id);

        // Security check for regional access
        if ($user->role !== 'admin' && $user->gunung_id != $gunungs->id) {
            abort(403, 'Anda tidak memiliki otoritas untuk gunung ini.');
        }

        $fotoPath = $gunungs->foto;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto_gunung', 'public');
        }

        $gunungs->update([
            'nama_gunung' => $request->nama,
            'tinggi_mdpl' => $request->tinggi,
            'lokasi'      => $request->lokasi,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $fotoPath,
            'status'      => $request->status, // Update status
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
        ]);

        return redirect('/gunung')->with('success', 'Data gunung berhasil diupdate.');
    }

    // ===============================
    // 🔴 DESTROY (HAPUS DATA)
    // ===============================
    public function destroy($id)
    {
        $user = Auth::user();
        $gunungs = GunungModel::findOrFail($id);

        if ($user->role !== 'admin' && $user->gunung_id != $gunungs->id) {
            abort(403, 'Anda tidak diizinkan menghapus gunung ini.');
        }

        $gunungs->delete();

        return redirect('/gunung')->with('success', 'Data gunung berhasil dihapus.');
    }

    // ===============================
    // 🟣 SHOW (DETAIL + RELASI)
    // ===============================
    public function show($id)
    {
        $user = Auth::user();
        $gunungs = GunungModel::with([
            'jalurs',
            'guides',
            'edukasis',
            'kondisis',
            'aturans',
            'photos'
        ])->findOrFail($id);

        if ($user->role !== 'admin' && $user->gunung_id != $gunungs->id) {
             abort(403, 'Bukan wilayah tugas Anda.');
        }

        return view('gunung.show', compact('gunungs'));
    }
  
}
