<?php

namespace App\Http\Controllers;

use App\Models\ReportModel;
use App\Models\WaterSource;
use App\Models\PhotoModel;
use App\Models\GunungModel;
use Illuminate\Http\Request;

class ValidationHubController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isStaff']);
    }

    /**
     * Display the validation hub
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $tab = $request->query('tab', 'trail'); // trail, water, photos
        
        $gunungs = GunungModel::all();

        // 1. Trail Reports
        $trailQuery = ReportModel::with(['user', 'gunung', 'jalur'])->latest();
        if ($user->role !== 'admin' && $user->gunung_id) {
            $trailQuery->where('gunung_id', $user->gunung_id);
        }
        $trailPending = (clone $trailQuery)->where('status', 'pending')->get();
        $trailAll = $trailQuery->paginate(10, ['*'], 'trail_page');

        // 2. Water Sources
        $waterQuery = WaterSource::with(['user', 'gunung', 'jalur'])->latest();
        if ($user->role !== 'admin' && $user->gunung_id) {
            $waterQuery->where('gunung_id', $user->gunung_id);
        }
        $waterPending = (clone $waterQuery)->where('is_verified', 0)->get();
        $waterAll = $waterQuery->paginate(10, ['*'], 'water_page');

        // 3. Social Photos
        $photoQuery = PhotoModel::with(['user', 'gunung'])->latest();
        if ($user->role !== 'admin' && $user->gunung_id) {
            $photoQuery->where('gunung_id', $user->gunung_id);
        }
        $photosPending = (clone $photoQuery)->where('status', 'pending')->get();
        $photosAll = $photoQuery->paginate(10, ['*'], 'photo_page');

        return view('admin.validation.index', compact(
            'trailPending', 'trailAll',
            'waterPending', 'waterAll',
            'photosPending', 'photosAll',
            'tab', 'gunungs'
        ));
    }

    /**
     * Unified Verification Action
     */
    public function verify(Request $request, $type, $id)
    {
        $status = $request->input('status', 'approved'); // approved/verified or rejected/pending
        $postToCommunity = $request->has('post_to_community');
        
        try {
            switch ($type) {
                case 'trail':
                    $item = ReportModel::findOrFail($id);
                    $newStatus = ($status === 'approved' ? 'verified' : 'pending');
                    $item->update(['status' => $newStatus]);

                    // ✨ AUTO-CREATE CHECKPOINT (Trail Report)
                    if ($newStatus === 'verified') {
                        $jalurId = $item->jalur_id
                            ?: \App\Models\JalurModel::where('gunung_id', $item->gunung_id)->value('id');
                        if ($jalurId && $item->latitude && $item->longitude) {
                            $text = strtolower((string) $item->laporan);
                            $cpType = 'warning';
                            if (str_contains($text, 'longsor') || str_contains($text, 'landslide') || str_contains($text, 'rorak')) {
                                $cpType = 'landslide';
                            } elseif (str_contains($text, 'bahaya') || str_contains($text, 'hazard') || str_contains($text, 'ambrol')) {
                                $cpType = 'hazard';
                            } elseif (str_contains($text, 'air') || str_contains($text, 'mata air')) {
                                $cpType = 'water_source';
                            }
                            \App\Models\CheckpointModel::firstOrCreate(
                                [
                                    'latitude' => $item->latitude,
                                    'longitude' => $item->longitude,
                                    'jalur_id' => $jalurId
                                ],
                                [
                                    'nama_checkpoint' => "[LAPORAN] " . mb_substr($item->laporan, 0, 80),
                                    'type' => $cpType,
                                    'description' => $item->laporan,
                                    'altitude' => null,
                                    'foto' => $item->foto,
                                ]
                            );
                        }
                    }

                    // ✨ AUTO-POST TO COMMUNITY (Trail)
                    if ($newStatus === 'verified' && $postToCommunity && $item->foto) {
                        PhotoModel::create([
                            'user_id' => $item->user_id,
                            'gunung_id' => $item->gunung_id,
                            'jalur_id' => $item->jalur_id,
                            'photo_path' => $item->foto,
                            'caption' => "[UPDATE JALUR] " . ($item->jalur->nama_jalur ?? 'Jalur Pendakian') . ": " . $item->laporan,
                            'status' => 'approved'
                        ]);
                    }
                    break;
                
                case 'water':
                    $item = WaterSource::findOrFail($id);
                    $isVerified = ($status === 'approved' ? 1 : 0);
                    $item->update(['is_verified' => $isVerified]);

                    // ✨ AUTO-CREATE CHECKPOINT (Water Source)
                    if ($isVerified) {
                        $jalurId = $item->jalur_id
                            ?: \App\Models\JalurModel::where('gunung_id', $item->gunung_id)->value('id');
                        if ($jalurId && $item->latitude && $item->longitude) {
                            \App\Models\CheckpointModel::firstOrCreate(
                                [
                                    'latitude' => $item->latitude,
                                    'longitude' => $item->longitude,
                                    'jalur_id' => $jalurId
                                ],
                                [
                                    'nama_checkpoint' => "💧 " . $item->nama_lokasi,
                                    'type' => 'water_source',
                                    'description' => "Status: " . $item->status,
                                    'altitude' => null,
                                    'foto' => $item->foto,
                                ]
                            );
                        }
                    }

                    // ✨ AUTO-POST TO COMMUNITY (Water)
                    if ($isVerified && $postToCommunity && $item->foto) {
                        PhotoModel::create([
                            'user_id' => $item->user_id,
                            'gunung_id' => $item->gunung_id,
                            'jalur_id' => $item->jalur_id,
                            'photo_path' => $item->foto,
                            'caption' => "[UPDATE MATA AIR] Status: " . strtoupper($item->status) . " di " . $item->nama_lokasi . " (" . ($item->gunung->nama_gunung ?? 'Gunung') . ")",
                            'status' => 'approved'
                        ]);
                    }
                    break;
                    
                case 'photo':
                    $item = PhotoModel::findOrFail($id);
                    $item->update(['status' => $status]); // pending, approved, rejected
                    break;

                default:
                    return back()->with('error', 'Tipe validasi tidak valid.');
            }

            $message = $status === 'approved' ? 'Data berhasil disetujui!' : 'Status data diperbarui.';
            return back()->with('success', $message);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses validasi: ' . $e->getMessage());
        }
    }

    /**
     * Quick Delete (Trash)
     */
    public function destroy($type, $id)
    {
        try {
            switch ($type) {
                case 'trail': ReportModel::destroy($id); break;
                case 'water': WaterSource::destroy($id); break;
                case 'photo': PhotoModel::destroy($id); break;
            }
            return back()->with('success', 'Data berhasil dihapus selamanya.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data.');
        }
    }
}
