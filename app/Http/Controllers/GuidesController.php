<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GuidesModel;
use App\Models\GunungModel;
use App\Models\NotifikasiModel;
use App\Models\EmergencyGuide;
use Illuminate\Support\Facades\Auth;


class GuidesController extends Controller
{
    // tampilkan semua data guide
    public function index()
    {
        $user = auth()->user();

        $guidesQuery = GuidesModel::with('gunung');
        $emergencyQuery = EmergencyGuide::query();

        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $guidesQuery->where('gunung_id', $user->gunung_id);
            } else {
                $guidesQuery->whereRaw('1 = 0');
            }
        }

        $guides = $guidesQuery->paginate(10);
        $emergencies = $emergencyQuery->orderBy('kategori')->paginate(10, ['*'], 'epage');
        return view('guide.index', compact('guides', 'emergencies'));
    }
    

    // tampilkan form create guide
    public function create()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $gunungs = GunungModel::where('id', $user->gunung_id)->get();
            } else {
                return redirect('/guide')->with('error', 'Anda harus ditugaskan ke gunung terlebih dahulu.');
            }
        } else {
            $gunungs = GunungModel::all();
        }
        return view('guide.create', compact('gunungs'));
    }

    // simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'nama_guide' => 'required|string|max:255',
            'kontak' => 'required|string|max:50',
            'bahasa_dikuasai' => 'nullable|string',
            'pengalaman' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        

         $guide = GuidesModel::create($request->all());
         // Tambahkan notifikasi setelah data gunung berhasil disimpan
         // 🔔 Notifikasi otomatis
        NotifikasiModel::create([
            'judul'   => 'Guide Baru Ditambahkan',
            'isi'     => 'Data Guide "' . $guide->nama_guide . '" berhasil ditambahkan.',
            'dibaca'  => 0,
            'user_id' => Auth::id(),
        ]);

        
        return redirect('/guide')->with('success', 'Guide berhasil ditambahkan!');
    }

    // tampilkan detail 1 guide
    public function show($id)
    {
        $guide = GuidesModel::with('gunung')->findOrFail($id);
        return view('guide.show', compact('guide'));
    }

    // tampilkan form edit
   // buka form edit
public function edit($id)
{
    $user = auth()->user();
    $guide = GuidesModel::findOrFail($id);
    
    if ($user->role !== 'admin' && $user->gunung_id != $guide->gunung_id) {
        abort(403, 'Akses ditolak (Bukan wilayah tugas Anda).');
    }

    if ($user->role !== 'admin') {
        $gunungs = GunungModel::where('id', $user->gunung_id)->get();
    } else {
        $gunungs = GunungModel::all();
    }
    return view('guide.edit', compact('guide', 'gunungs'));
}

// proses update
public function update(Request $request, $id)
{
    $guide = GuidesModel::findOrFail($id);

    $guide->update([
        'gunung_id' => $request->gunung_id,
        'nama_guide' => $request->nama_guide,
        'kontak' => $request->kontak,
        'bahasa_dikuasai' => $request->bahasa_dikuasai,
        'pengalaman' => $request->pengalaman,
        'rating' => $request->rating,
    ]);

    return redirect('/guide')->with('success', 'Data guide berhasil diperbarui!');
}


    // hapus data guide
    public function destroy($id)
    {
        $guide = GuidesModel::findOrFail($id);
        $guide->delete();

        return redirect('/guide')->with('success', 'Guide berhasil dihapus!');
    }
}
