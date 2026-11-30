<?php

namespace App\Http\Controllers;

use App\Jobs\SendBroadcastNotificationJob;
use Illuminate\Http\Request;
use App\Models\NotifikasiModel;
use App\Models\GunungModel;

class BroadcastController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = NotifikasiModel::whereNull('user_id');

        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $query->where('gunung_id', $user->gunung_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $history = $query->latest()->get();
        return view('broadcast.index', compact('history'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $gunungs = GunungModel::where('id', $user->gunung_id)->get();
            } else {
                return redirect('/broadcast')->with('error', 'Anda harus ditugaskan ke gunung terlebih dahulu.');
            }
        } else {
            $gunungs = GunungModel::all();
        }
        return view('broadcast.create', compact('gunungs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required', // Info, Warning, Danger
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'target' => 'required', // All Users or Specific Mountain (simulation)
        ]);

        $user = auth()->user();
        
        // Security check for target
        if ($user->role !== 'admin') {
            if ($request->target == 'all' || $request->target != $user->gunung_id) {
                abort(403, 'Anda hanya boleh melakukan broadcast untuk gunung tugas Anda.');
            }
        }

        $judul = $request->judul;
        // Tambahkan emotikon berdasarkan tipe agar lebih menarik di HP
        if ($request->type == 'warning') {
            $judul = "⚠️ " . $judul;
        } elseif ($request->type == 'danger') {
            $judul = "🚨 " . $judul;
        } else {
            $judul = "ℹ️ " . $judul;
        }

        // Determine gunung_id for DB
        $gunungId = ($request->target !== 'all' && is_numeric($request->target)) ? $request->target : null;

        // Simpan sebagai Notifikasi Global (user_id = JS null)
        NotifikasiModel::create([
            'user_id' => null, // Global Broadcast
            'judul' => $judul,
            'isi' => $request->isi,
            'type' => $request->type ?? 'info',
            'gunung_id' => $gunungId,
            'dibaca' => 0
        ]);

        $topic = 'broadcast_alerts';
        if ($request->target !== 'all' && is_numeric($request->target)) {
            $topic = 'gunung_' . $request->target;
        }

        // Sync call — isolate FCM failures so broadcast history still saves
        try {
            (new \App\Jobs\SendBroadcastNotificationJob(
                topic: $topic,
                title: $judul,
                body: $request->isi,
                type: (string) ($request->type ?? 'info'),
                target: (string) $request->target
            ))->handle();

            return redirect('/broadcast')->with('success', "Broadcast tersimpan. Push notification dikirim ke topic {$topic}.");
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Broadcast push failed', [
                'topic' => $topic,
                'error' => $e->getMessage(),
            ]);

            return redirect('/broadcast')->with('error', "Broadcast tersimpan, tapi push gagal: {$e->getMessage()}");
        }
    }

    public function destroy($id)
    {
        $notif = NotifikasiModel::findOrFail($id);
        $notif->delete();
        return redirect('/broadcast')->with('success', 'Riwayat broadcast dihapus.');
    }
}
