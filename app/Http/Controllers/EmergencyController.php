<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmergencyGuide;
use App\Models\NotifikasiModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EmergencyController extends Controller
{
    public function index()
    {
        $guides = EmergencyGuide::all();
        return view('emergency.index', compact('guides'));
    }

    public function create()
    {
        return view('emergency.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'kategori' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('emergency', 'public');
        }

        $guide = EmergencyGuide::create($data);

        NotifikasiModel::create([
            'judul' => 'Panduan Darurat Baru',
            'isi' => 'Panduan "' . $guide->judul . '" telah ditambahkan.',
            'dibaca' => 0,
            'user_id' => Auth::id(),
        ]);

        return redirect('/emergency-toolkit')->with('success', 'Panduan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $guide = EmergencyGuide::findOrFail($id);
        return view('emergency.edit', compact('guide'));
    }

    public function update(Request $request, $id)
    {
        $guide = EmergencyGuide::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'kategori' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($guide->foto) {
                Storage::disk('public')->delete($guide->foto);
            }
            $data['foto'] = $request->file('foto')->store('emergency', 'public');
        }

        $guide->update($data);

        return redirect('/emergency-toolkit')->with('success', 'Panduan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $guide = EmergencyGuide::findOrFail($id);
        if ($guide->foto) {
            Storage::disk('public')->delete($guide->foto);
        }
        $guide->delete();

        return redirect('/emergency-toolkit')->with('success', 'Panduan berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file_csv');
        $handle = fopen($file->getRealPath(), "r");
        
        // Skip header
        fgetcsv($handle);

        $count = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            EmergencyGuide::create([
                'judul' => $data[0],
                'deskripsi' => $data[1],
                'kategori' => $data[2] ?? 'Umum',
            ]);
            $count++;
        }

        fclose($handle);

        return redirect('/emergency-toolkit')->with('success', $count . ' data panduan berhasil diimport!');
    }
}
