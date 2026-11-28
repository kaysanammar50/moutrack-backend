<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use App\Services\TripPlannerService;
use Illuminate\Http\Request;

class ApiTripPlannerController extends Controller
{
    protected $tripPlanner;

    public function __construct(TripPlannerService $tripPlanner)
    {
        $this->tripPlanner = $tripPlanner;
    }

    /**
     * GENERATE TRIP PLAN
     * GET /api/trip-planner/generate
     * 
     * Query Params:
     * - gunung_id: required
     * - duration: optional (default: 2)
     * - skill_level: optional (beginner, intermediate, advanced)
     * - origin_city: optional (default: Lokal)
     */
    public function generate(Request $request)
    {
        $request->validate([
            'gunung_id' => 'required|exists:gunungs,id',
            'duration' => 'nullable|integer|min:1|max:7',
            'skill_level' => 'nullable|string|in:beginner,intermediate,advanced',
            'origin_city' => 'nullable|string|max:50',
        ]);

        $gunung = GunungModel::findOrFail($request->gunung_id);
        $duration = $request->input('duration', 2);
        $skillLevel = $request->input('skill_level', 'intermediate');
        $originCity = $request->input('origin_city', 'Lokal');

        $plan = $this->tripPlanner->generate($gunung, $duration, $skillLevel, $originCity);

        return response()->json([
            'success' => true,
            'message' => 'Trip plan generated successfully',
            'data' => $plan
        ]);
    }
}
