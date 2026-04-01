<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AturanModel;

class ApiAturanController extends Controller
{
    public function apiIndex($gunung_id) {
    $aturan = AturanModel::where('gunung_id', $gunung_id)->get();

    return response()->json([
        'status' => 'success',
        'message' => 'Data aturan berhasil diambil',
        'data' => $aturan
    ]);
}

public function apiShow($id) {
    $aturan = AturanModel::findOrFail($id);

    return response()->json([
        'status' => 'success',
        'message' => 'Detail aturan berhasil diambil',
        'data' => $aturan
    ]);
}

}
