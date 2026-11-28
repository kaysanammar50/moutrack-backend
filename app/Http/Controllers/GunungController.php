<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use App\Models\NotifikasiModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
    if (!$user || !in_array($user->role, ['admin', 'officer'])) {
        abort(403, 'Akses ditolak');
    }

    $query = GunungModel::query();

    // 🚩 Filter by assigned mountain if not admin
    if ($user->role !== 'admin') {
        if ($user->gunung_id) {
            $query->where('id', $user->gunung_id);
        } else {
            // Jika officer tapi belum ditugaskan gunung, kosongkan list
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

            // 📊 Filter per_page (default 10)
        $perPage = (int) $request->input('per_page', 10);
        $perPage = $perPage > 0 ? $perPage : 10;

        // 🏔️ Filter by status if provided (buka/tutup)
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $gunungs = $query->paginate($perPage);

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
            'foto'      => 'nullable|image|mimes:jpg,png,jpeg,webp,svg|max:51200', // Increased to 50MB for HD images
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        // 📸 Simpan foto dengan resize otomatis
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            try {
                $file = $request->file('foto');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // Pastikan folder ada
                $directory = public_path('storage/foto_gunung');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                
                // Store file langsung ke public/storage/foto_gunung
                $fotoPath = $file->storeAs('foto_gunung', $filename, 'public');
            } catch (\Exception $e) {
                return redirect()->back()->withErrors(['foto' => 'Gagal upload gambar: ' . $e->getMessage()]);
            }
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

        $request->validate([
            'nama'      => 'required',
            'deskripsi' => 'required',
            'lokasi'    => 'required',
            'tinggi'    => 'required|integer',
            'foto'      => 'nullable|image|mimes:jpg,png,jpeg,webp,svg|max:51200', // Increased to 50MB
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        $fotoPath = $gunungs->foto;
        if ($request->hasFile('foto')) {
            // Delete old photo if it exists
            if ($gunungs->foto && \Illuminate\Support\Facades\Storage::exists('public/' . $gunungs->foto)) {
                \Illuminate\Support\Facades\Storage::delete('public/' . $gunungs->foto);
            }
            
            try {
                // Store file langsung ke public/storage/foto_gunung
                $file = $request->file('foto');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // Pastikan folder ada
                $directory = public_path('storage/foto_gunung');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                
                $fotoPath = $file->storeAs('foto_gunung', $filename, 'public');
            } catch (\Exception $e) {
                return redirect()->back()->withErrors(['foto' => 'Gagal upload gambar: ' . $e->getMessage()]);
            }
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

    /**
     * 🛡️ TOGGLE STATUS (OPEN/CLOSED)
     * Quick action from Dashboard or Index
     */
    public function toggleStatus($id)
    {
        $user = Auth::user();
        $gunung = GunungModel::findOrFail($id);

        // Security Check
        if ($user->role !== 'admin' && $user->gunung_id != $gunung->id) {
            return back()->with('error', 'Anda tidak diizinkan mengubah status gunung ini.');
        }

        // Toggle logic
        $oldStatus = $gunung->status;
        $newStatus = ($oldStatus === 'buka') ? 'tutup' : 'buka';
        
        $gunung->status = $newStatus;
        $gunung->save();

        // 🔔 DB Notification
        if ($newStatus === 'tutup') {
            $judul = '⚠️ GUNUNG ' . strtoupper($gunung->nama_gunung) . ' DITUTUP';
            $isi   = 'Perhatian! Pendakian Gunung ' . $gunung->nama_gunung . ' ditutup sementara karena alasan keamanan/cuaca. Harap tunda rencana Anda.';
            $type  = 'warning';
        } else {
            $judul = '✅ GUNUNG ' . strtoupper($gunung->nama_gunung) . ' DIBUKA KEMBALI';
            $isi   = 'Kabar baik! Pendakian Gunung ' . $gunung->nama_gunung . ' kini telah dibuka kembali. Tetap utamakan keselamatan!';
            $type  = 'info';
        }

        NotifikasiModel::create([
            'judul'     => $judul,
            'isi'       => $isi,
            'dibaca'    => 0,
            'user_id'   => null, // Global broadcast
            'gunung_id' => $gunung->id,
            'type'      => $type,
        ]);

        // 📡 FCM REAL-TIME PUSH — Send to all subscribers of this mountain's topic
        try {
            (new \App\Jobs\SendBroadcastNotificationJob(
                topic:  'broadcast_alerts', // All users topic
                title:  $judul,
                body:   $isi,
                type:   $type,
                target: (string) $gunung->id
            ))->handle();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('FCM push for toggle failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Status gunung ' . $gunung->nama_gunung . ' berhasil diubah menjadi ' . strtoupper($newStatus));
    }
}
