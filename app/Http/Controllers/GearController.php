<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gear;
use App\Models\SarAsset;

class GearController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $gears = Gear::paginate(10);
        $sarAssets = SarAsset::with('gunung')->orderBy('name')->get();
        return view('gear.index', compact('gears', 'sarAssets'));
    }

    public function create()
    {
        return view('gear.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gear' => 'required|string|max:100',
            'kategori' => 'required',
            'icon_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('icon_url')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->icon_url->extension();
            $path = $request->file('icon_url')->storeAs('gear_icons', $imageName, 'public');
            $data['icon_url'] = $path;
        }

        Gear::create($data);

        return redirect('/gear')->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $gear = Gear::findOrFail($id);
        return view('gear.edit', compact('gear'));
    }

    public function update(Request $request, $id)
    {
        $gear = Gear::findOrFail($id);
        $request->validate([
            'nama_gear' => 'required|string|max:100',
            'kategori' => 'required',
            'icon_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('icon_url')) {
            // Delete old icon if exists
            if ($gear->icon_url && \Illuminate\Support\Facades\Storage::disk('public')->exists($gear->icon_url)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($gear->icon_url);
            }

            $imageName = time() . '_' . uniqid() . '.' . $request->icon_url->extension();
            $path = $request->file('icon_url')->storeAs('gear_icons', $imageName, 'public');
            $data['icon_url'] = $path;
        }

        $gear->update($data);

        return redirect('/gear')->with('success', 'Peralatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gear = Gear::findOrFail($id);
        $gear->delete();

        return redirect('/gear')->with('success', 'Peralatan berhasil dihapus.');
    }
}
