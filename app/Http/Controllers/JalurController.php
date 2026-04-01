<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JalurModel;
use App\Models\GunungModel;
use App\Models\NotifikasiModel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class JalurController extends Controller
{
    // =======================
    // TAMPILKAN LIST JALUR + SEARCH & FILTER
    // =======================
    public function index(Request $request)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Cek role staff
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'officer', 'sar'])) {
            abort(403, 'Akses ditolak');
        }

        // Ambil parameter search & filter dari form
        $search = $request->input('search');
        $filterKesulitan = $request->input('tingkat_kesulitan');

        // Query dasar
        $query = JalurModel::with('gunung');

        // 🚩 Filter by assigned mountain if not admin
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $query->where('gunung_id', $user->gunung_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $jalurs = $query->when($search, function ($query, $search) {
                // cari berdasarkan nama jalur atau nama gunung (grouped to preserve scoped filter)
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_jalur', 'like', "%{$search}%")
                      ->orWhereHas('gunung', function ($mountainQuery) use ($search) {
                          $mountainQuery->where('nama_gunung', 'like', "%{$search}%");
                      });
                });
            })
            ->when($filterKesulitan, function ($query, $filterKesulitan) {
                // filter berdasarkan tingkat kesulitan
                return $query->where('tingkat_kesulitan', $filterKesulitan);
            })
            ->orderBy('nama_jalur', 'asc')
            ->paginate(10);

        return view('jalur.index', compact('jalurs', 'search', 'filterKesulitan'));
    }

    // =======================
    // FORM TAMBAH
    // =======================
    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $gunungs = GunungModel::where('id', $user->gunung_id)->get();
            } else {
                return redirect('/jalur')->with('error', 'Anda harus ditugaskan ke gunung tertentu sebelum menambah jalur.');
            }
        } else {
            $gunungs = GunungModel::all();
        }
        
        return view('jalur.create', compact('gunungs'));
    }

    // =======================
    // SIMPAN DATA BARU
    // =======================

public function store(Request $request)
{
    $request->validate([
        'gunung_id' => 'required',
        'nama_jalur' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'estimasi_waktu' => 'required|string',
        'tingkat_kesulitan' => 'required|string',
        'foto_peta' => 'nullable|mimes:jpg,jpeg,png,pdf|max:20480',
        'geo_json' => 'nullable|file|max:5120', // Max 5MB for GeoJSON
    ], [
        'foto_peta.mimes' => 'File harus berformat JPG, JPEG, PNG, atau PDF',
        'foto_peta.max' => 'Ukuran file tidak boleh lebih dari 20MB',
        'geo_json.max' => 'File GeoJSON tidak boleh lebih dari 5MB',
    ]);

    $fotoPeta = null;
    if ($request->hasFile('foto_peta')) {
        try {
            $fotoPeta = $request->file('foto_peta')->store('foto_peta', 'public');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal upload file: ' . $e->getMessage());
        }
    }

    $jalur = JalurModel::create([
        'gunung_id' => $request->gunung_id,
        'nama_jalur' => $request->nama_jalur,
        'deskripsi' => $request->deskripsi,
        'estimasi_waktu' => $request->estimasi_waktu,
        'tingkat_kesulitan' => $request->tingkat_kesulitan,
        'foto_peta' => $fotoPeta,
        'path_json' => $request->hasFile('geo_json') ? file_get_contents($request->file('geo_json')->getRealPath()) : null,
    ]);

    NotifikasiModel::create([
        'judul'   => 'Jalur Baru Ditambahkan',
        'isi'     => 'Data Jalur "' . $jalur->nama_jalur . '" berhasil ditambahkan.',
        'dibaca'  => 0,
        'user_id' => Auth::id(),
    ]);

    return redirect('/jalur')->with('success', 'Data jalur berhasil ditambahkan');
}

    // =======================
    // FORM EDIT
    // =======================
    public function edit($id)
    {
        $jalur = JalurModel::findOrFail($id);
        $gunungs = GunungModel::all();
        return view('jalur.edit', compact('jalur', 'gunungs'));
    }

    // =======================
    // UPDATE DATA
    // =======================
    public function update(Request $request, $id)
    {
        $jalur = JalurModel::findOrFail($id);

        $request->validate([
            'gunung_id' => 'required',
            'nama_jalur' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'estimasi_waktu' => 'required|string',
            'tingkat_kesulitan' => 'required|string',
            'foto_peta' => 'nullable|mimes:jpg,jpeg,png,pdf|max:10240',
            'geo_json' => 'nullable|file|max:5120',
        ]);

        $fotoPeta = $jalur->foto_peta;

        if ($request->hasFile('foto_peta')) {
            if ($jalur->foto_peta && Storage::exists('public/' . $jalur->foto_peta)) {
                Storage::delete('public/' . $jalur->foto_peta);
            }
            $fotoPeta = $request->file('foto_peta')->store('foto_peta', 'public');
        }

        $jalur->update([
            'gunung_id' => $request->gunung_id,
            'nama_jalur' => $request->nama_jalur,
            'deskripsi' => $request->deskripsi,
            'estimasi_waktu' => $request->estimasi_waktu,
            'tingkat_kesulitan' => $request->tingkat_kesulitan,
            'foto_peta' => $fotoPeta,
            'path_json' => $request->hasFile('geo_json') ? file_get_contents($request->file('geo_json')->getRealPath()) : $jalur->path_json,
        ]);

        return redirect('/jalur')->with('success', 'Data jalur berhasil diperbarui');
    }

    // =======================
    // DETAIL
    // =======================
    public function show($id)
    {
        $jalur = JalurModel::with('gunung')->findOrFail($id);
        return view('jalur.show', compact('jalur'));
    }

    // =======================
    // HAPUS DATA
    // =======================
    public function destroy($id)
    {
        $jalur = JalurModel::findOrFail($id);

        if ($jalur->foto_peta && Storage::exists('public/' . $jalur->foto_peta)) {
            Storage::delete('public/' . $jalur->foto_peta);
        }

        $jalur->delete();
        return redirect('/jalur')->with('success', 'Data jalur berhasil dihapus');
    }
}
