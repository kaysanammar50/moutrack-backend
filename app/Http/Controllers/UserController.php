<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\GunungModel;

class UserController extends Controller
{
    // Fungsi untuk menampilkan daftar user
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        $gunungs = GunungModel::all();
        return view('users.index', compact('users', 'gunungs', 'search'));
    }

    // Ganti Role User
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Prevent changing self role (Security Check)
        if ($id == Auth::id()) {
            return redirect('/users')->with('error', 'Anda tidak bisa mengubah role Anda sendiri untuk mencegah penguncian akun!');
        }

        $request->validate([
            'role' => 'required|in:admin,officer,user',
            'gunung_id' => 'nullable|exists:gunungs,id'
        ]);

        // 🛡️ FIX: 'role' tidak ada di $fillable, jadi harus di-set secara eksplisit
        $user->role = $request->role;
        
        // Jika role adalah officer, simpan gunung_id-nya
        if ($request->role === 'officer') {
            $user->gunung_id = $request->gunung_id;
        } else {
            // Jika dikembalikan ke admin atau user biasa, hapus penugasan gunungnya
            $user->gunung_id = null;
        }

        $user->save();

        $msg = 'Role user "' . $user->name . '" berhasil diubah menjadi ' . $request->role;
        if ($user->gunung_id) {
            $msg .= ' (Tugas: ' . $user->gunung->nama_gunung . ')';
        }

        return redirect('/users')->with('success', $msg);
    }

    // Hapus User (Ban/Kick)
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting self
        if($user->id_user == auth()->id()){
             return redirect('/users')->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return redirect('/users')->with('success', 'User berhasil dihapus dari sistem.');
    }

    // Profile Page (Premium View)
    public function profile()
    {
        $user = Auth::user();
        
        // Ambil statistik - Gunakan id_user sesuai primary key User
        $stats = [
            'climbs' => \App\Models\HikerManifest::where('user_id', $user->id_user)->where('status', 'completed')->count(),
            'reviews' => \App\Models\ReviewModel::where('user_id', $user->id_user)->count(),
            'contributions' => \App\Models\PhotoModel::where('user_id', $user->id_user)->count(),
        ];

        return view('profile', compact('user', 'stats'));
    }
}
