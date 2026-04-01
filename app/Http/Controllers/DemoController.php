<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SosAlert;
use App\Models\User;
use App\Models\GunungModel;
use Carbon\Carbon;

class DemoController extends Controller
{
    /**
     * Trigger a mock SOS alert for presentation demonstration.
     */
    public function triggerSos(Request $request)
    {
        // Find a demo user or use ID 1 (Admin) as sender
        $user = User::where('role', 'user')->first() ?? User::find(1);
        
        // Target: Mount Kerinci (ID 14) or first available
        $gunung = GunungModel::find(14) ?? GunungModel::first();
        
        if (!$gunung) {
            return response()->json([
                'success' => false,
                'message' => 'No mountain found in database to trigger SOS.'
            ], 404);
        }

        // Create the SOS alert
        $sos = SosAlert::create([
            'user_id' => $user->id_user ?? $user->id,
            'gunung_id' => $gunung->id,
            'latitude' => $gunung->latitude + 0.005, // Slightly offset from peak
            'longitude' => $gunung->longitude + 0.005,
            'message' => 'TOLONG! Saya cedera kaki di dekat jalur puncak Kerinci (DEMO PRESENTASI)',
            'status' => 'pending',
            'created_at' => Carbon::now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'SOS Alert successfully triggered for demo!',
            'data' => $sos
        ]);
    }

    /**
     * Reset demo data (optional cleanup)
     */
    public function resetDemo()
    {
        SosAlert::where('message', 'like', '%DEMO PRESENTASI%')->delete();
        return response()->json(['success' => true, 'message' => 'Demo data cleared.']);
    }
}
