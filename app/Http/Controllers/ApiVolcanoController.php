<?php

namespace App\Http\Controllers;

use App\Models\GunungModel;
use App\Services\VolcanoService;
use Illuminate\Http\Request;

class ApiVolcanoController extends Controller
{
    protected $volcanoService;

    public function __construct(VolcanoService $volcanoService)
    {
        $this->volcanoService = $volcanoService;
    }

    /**
     * Get real-time status for a specific mountain
     */
    public function show($id)
    {
        $gunung = GunungModel::find($id);
        if (!$gunung) {
            return response()->json(['success' => false, 'message' => 'Gunung tidak ditemukan'], 404);
        }

        $status = $this->volcanoService->getStatusByMountainName($gunung->nama_gunung);

        if (!$status) {
            return response()->json([
                'success' => true,
                'data' => [
                    'name' => $gunung->nama_gunung,
                    'level' => 1,
                    'status' => 'Normal',
                    'recommendation' => 'Tetap waspada dan ikuti arahan petugas.',
                    'source' => 'System Fallback'
                ]
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $status
        ]);
    }

    /**
     * Get all active volcano alerts
     */
    public function index()
    {
        $all = $this->volcanoService->getActiveVolcanoStatus();
        return response()->json([
            'success' => true,
            'data' => $all
        ]);
    }
}
