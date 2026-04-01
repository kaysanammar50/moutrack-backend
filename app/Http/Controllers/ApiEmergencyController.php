<?php

namespace App\Http\Controllers;

use App\Models\EmergencyGuide;
use Illuminate\Http\Request;

class ApiEmergencyController extends Controller
{
    public function index()
    {
        $guides = EmergencyGuide::all();
        return response()->json([
            'success' => true,
            'message' => 'List Panduan Darurat',
            'data' => $guides
        ]);
    }
}
