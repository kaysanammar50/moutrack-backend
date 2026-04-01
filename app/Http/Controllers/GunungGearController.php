<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GunungModel;
use App\Models\Gear;
use App\Models\GunungGear;

class GunungGearController extends Controller
{
    public function index($gunung_id)
    {
        $gunung = GunungModel::with('gears')->findOrFail($gunung_id);
        $allGears = Gear::all();
        
        return view('gunung.gears', compact('gunung', 'allGears'));
    }

    public function store(Request $request, $gunung_id)
    {
        $request->validate([
            'gear_id' => 'required|exists:gears,id',
            'trip_type' => 'required|in:tektok,camp,both',
            'min_quantity' => 'required|integer|min:1',
            'unit' => 'required|string',
        ]);

        $gunung = GunungModel::findOrFail($gunung_id);
        
        // Sync without detaching would be more complex for multiple trip types of same gear, 
        // but typically one gear has one requirement profile per mountain.
        $gunung->gears()->syncWithoutDetaching([
            $request->gear_id => [
                'status' => $request->status ?? 'Wajib',
                'catatan_khusus' => $request->catatan_khusus,
                'trip_type' => $request->trip_type,
                'min_quantity' => $request->min_quantity,
                'unit' => $request->unit,
                'is_per_day' => $request->has('is_per_day') ? 1 : 0,
            ]
        ]);

        return redirect()->back()->with('success', 'Persyaratan alat berhasil ditambahkan.');
    }

    public function destroy($gunung_id, $gear_id)
    {
        $gunung = GunungModel::findOrFail($gunung_id);
        $gunung->gears()->detach($gear_id);

        return redirect()->back()->with('success', 'Persyaratan alat berhasil dihapus.');
    }
}
