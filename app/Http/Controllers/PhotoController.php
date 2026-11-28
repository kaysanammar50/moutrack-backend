<?php

namespace App\Http\Controllers;



use App\Models\PhotoModel;
use App\Models\GunungModel;
use App\Models\JalurModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = PhotoModel::with(['gunung', 'jalur']);

        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $query->where('gunung_id', $user->gunung_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $photos = $query->get();
        return view('photo.index', compact('photos'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $gunungs = GunungModel::where('id', $user->gunung_id)->get();
                $jalurs = JalurModel::where('gunung_id', $user->gunung_id)->get();
            } else {
                return redirect('/photos')->with('error', 'Anda harus ditugaskan ke gunung terlebih dahulu.');
            }
        } else {
            $gunungs = GunungModel::all();
            $jalurs = JalurModel::all();
        }
        return view('photo.create', compact('gunungs', 'jalurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gunung_id' => 'nullable|exists:gunungs,id',
            'jalur_id' => 'nullable|exists:jalurs,id',
            'photo_path' => 'required|file|mimes:jpeg,png,jpg,gif,webp,svg|max:5120',
            'caption' => 'nullable|string',
        ]);

        $path = $request->file('photo_path')->store('photos', 'public');

        PhotoModel::create([
            'gunung_id' => $request->gunung_id,
            'jalur_id' => $request->jalur_id,
            'photo_path' => $path,
            'caption' => $request->caption,
        ]);

        return redirect('/photos')->with('success', 'Foto berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $photo = PhotoModel::findOrFail($id);
        if (Storage::exists('public/' . $photo->photo_path)) {
            Storage::delete('public/' . $photo->photo_path);
        }
        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus!');
    }
}

