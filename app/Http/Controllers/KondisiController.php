<?php

namespace App\Http\Controllers;

use App\Models\KondisiModel;
use App\Models\GunungModel;
use App\Models\JalurModel;
use Illuminate\Http\Request;

use App\Models\NotifikasiModel;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

class KondisiController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isStaff']);
    }

    // Menampilkan daftar kondisi
    public function index()
    {
        $user = auth()->user();
        $query = KondisiModel::with(['gunung', 'jalur']);

        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $query->where('gunung_id', $user->gunung_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $kondisis = $query->paginate(10);
        return view('kondisi.index', compact('kondisis'));
    }

    // Form tambah kondisi
    public function create()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $gunungs = GunungModel::where('id', $user->gunung_id)->get();
                $jalurs = JalurModel::where('gunung_id', $user->gunung_id)->get();
            } else {
                return redirect('/kondisi')->with('error', 'Anda harus ditugaskan ke gunung terlebih dahulu.');
            }
        } else {
            $gunungs = GunungModel::all();
            $jalurs = JalurModel::all();
        }
        return view('kondisi.create', compact('gunungs', 'jalurs'));
    }

    // Simpan kondisi baru
    public function store(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'jalur_id' => 'required|exists:jalurs,id',
            'kondisi' => 'required|string',
            'sumber' => 'nullable|string',
        ]);

        $kondisi = KondisiModel::create($request->all());

        // LOGIC BROADCAST INTEGRATED
        if ($request->has('broadcast')) {
            $gunung = GunungModel::find($request->gunung_id);
            $jalur  = JalurModel::find($request->jalur_id);
            
            $judul = "⚠️ Update Kondisi: " . $gunung->nama_gunung;
            $isi = "Jalur " . $jalur->nama_jalur . ": " . $request->kondisi;
            
            NotifikasiModel::create([
                'user_id' => null, // Global Broadcast
                'judul'   => $judul,
                'isi'     => $isi,
                'dibaca'  => 0
            ]);
            
            // Send FCM Notification
            $this->sendFCMBroadcast($judul, $isi, 'warning');
        }

        return redirect('/kondisi')->with('success', 'Data kondisi berhasil ditambahkan' . ($request->has('broadcast') ? ' & disiarkan ke user!' : '!'));
    }

    // Form edit kondisi
    public function edit($id)
    {
        $user = auth()->user();
        $kondisi = KondisiModel::findOrFail($id);
        
        if ($user->role !== 'admin' && $user->gunung_id != $kondisi->gunung_id) {
            abort(403, 'Akses ditolak (Bukan wilayah tugas Anda).');
        }

        if ($user->role !== 'admin') {
            $gunungs = GunungModel::where('id', $user->gunung_id)->get();
            $jalurs = JalurModel::where('gunung_id', $user->gunung_id)->get();
        } else {
            $gunungs = GunungModel::all();
            $jalurs = JalurModel::all();
        }
        return view('kondisi.edit', compact('kondisi', 'gunungs', 'jalurs'));
    }

    // Update kondisi
    public function update(Request $request, $id)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'jalur_id' => 'required|exists:jalurs,id',
            'kondisi' => 'required|string',
            'sumber' => 'nullable|string',
        ]);

        $kondisi = KondisiModel::findOrFail($id);
        $kondisi->update($request->all());

        // LOGIC BROADCAST INTEGRATED
        if ($request->has('broadcast')) {
            $gunung = GunungModel::find($request->gunung_id);
            $jalur  = JalurModel::find($request->jalur_id);

            $judul = "ℹ️ Update Terkini: " . $gunung->nama_gunung;
            $isi = "Jalur " . $jalur->nama_jalur . ": " . $request->kondisi;
            
            NotifikasiModel::create([
                'user_id' => null, // Global Broadcast
                'judul'   => $judul,
                'isi'     => $isi,
                'dibaca'  => 0
            ]);
            
            // Send FCM Notification
            $this->sendFCMBroadcast($judul, $isi, 'info');
        }

        return redirect('/kondisi')->with('success', 'Data kondisi berhasil diperbarui' . ($request->has('broadcast') ? ' & disiarkan ulang!' : '!'));
    }

    public function show($id)
    {
        // Ambil data kondisi berdasarkan ID, sekalian relasi gunung & jalur
        $kondisi = KondisiModel::with(['gunung', 'jalur'])->findOrFail($id);

        // Kirim data ke view kondisi.show
        return view('kondisi.show', compact('kondisi'));
    }

    // Hapus kondisi
    public function destroy($id)
    {
        $kondisi = KondisiModel::findOrFail($id);
        $kondisi->delete();

        return redirect('/kondisi')->with('success', 'Data kondisi berhasil dihapus!');
    }
    
    /**
     * Send FCM broadcast notification
     */
    private function sendFCMBroadcast($judul, $isi, $type = 'info')
    {
        try {
            // Initialize Firebase using Factory directly
            $credentialsPath = storage_path('firebase-adminsdk.json');
            
            if (!file_exists($credentialsPath)) {
                throw new \Exception("Firebase credentials file not found");
            }
            
            $factory = (new Factory)->withServiceAccount($credentialsPath);
            $messaging = $factory->createMessaging();
            
            // Create notification
            $notification = Notification::create($judul, $isi);

            // Create cloud message to broadcast_alerts topic
            $message = CloudMessage::withTarget('topic', 'broadcast_alerts')
                ->withNotification($notification)
                ->withData([
                    'type' => $type,
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                ]);

            // Send notification
            $messaging->send($message);
            
            Log::info("FCM sent from KondisiController: {$judul}");
            
        } catch (\Exception $e) {
            Log::error("FCM Error in KondisiController: " . $e->getMessage());
        }
    }
}
