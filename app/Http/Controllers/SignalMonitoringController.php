<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SignalPoint;
use App\Models\GunungModel;
use App\Models\SosAlert;
use App\Models\HazardZone;
use App\Models\SarAsset;
use App\Models\DutyLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SignalMonitoringController extends Controller
{
    /**
     * Show signal monitoring dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $gunung_id = $request->query('gunung_id');
        
        // If officer/SAR without filter, auto-set to their assigned mountain
        if (!$gunung_id && in_array($user->role, ['officer', 'sar']) && $user->gunung_id) {
            $gunung_id = $user->gunung_id;
        }
        
        $gunungs = GunungModel::all();
        $allGunungs = $gunungs; // Pastikan variabel untuk marker peta tersedia
        
        // Fetch Signals (Latest position per user)
        $latestSignalsSub = SignalPoint::selectRaw('user_id, gunung_id, MAX(id) as max_id')
            ->groupBy('user_id', 'gunung_id');

        $signals = SignalPoint::joinSub($latestSignalsSub, 'latest', function ($join) {
                $join->on('signal_points.id', '=', 'latest.max_id');
            })
            ->with(['user' => function($q) {
                $q->select('id_user', 'name', 'gender', 'phone_number', 'avatar', 'profile_photo_path', 'hiking_level', 'role')
                  ->with('currentManifest');
            }, 'gunung:id,nama_gunung']);

        if ($gunung_id) {
            $signals->where('signal_points.gunung_id', $gunung_id);
        }

        $signals = $signals->get();

        // Fetch ACTIVE SOS Alerts (Pending/Responding) for Sidebar
        $sosQuery = \App\Models\SosAlert::with(['user', 'gunung', 'jalur'])->whereIn('status', ['pending', 'responding']);
        if ($gunung_id) {
            $sosQuery->where('gunung_id', $gunung_id);
        }
        $recentSos = $sosQuery->latest()->get();

        $selectedGunung = $gunung_id ? GunungModel::find($gunung_id) : null;
        
        // AI Risk Analysis
        $riskAnalyzer = app(\App\Services\RiskAnalyzer::class);
        $hikerRisks = $riskAnalyzer->analyzeAllActiveHikers();

        // Fetch Hazard Zones for the selected mountain
        $hazardZones = $gunung_id ? HazardZone::where('gunung_id', $gunung_id)->where('is_active', true)->get() : collect([]);

        // Phase 12: Fetch SAR Assets & Duty Logs
        $sarAssetsQuery = SarAsset::with('gunung');
        $dutyLogsQuery = DutyLog::with(['user', 'handoverTo']);
        
        if ($gunung_id) {
            $sarAssetsQuery->where('gunung_id', $gunung_id);
            $dutyLogsQuery->where('gunung_id', $gunung_id);
        }
        
        $sarAssets = $sarAssetsQuery->orderBy('name')->get();
        $dutyLogs = $dutyLogsQuery->latest()->take(20)->get();

        // Fetch eligible officers for handover (assigned to same mountain)
        $officers = $gunung_id ? \App\Models\User::where('gunung_id', $gunung_id)
            ->whereIn('role', ['officer', 'sar'])
            ->where('id_user', '!=', Auth::id())
            ->get() : collect([]);
        
        return view('monitoring.signal', compact(
            'signals', 'gunungs', 'gunung_id', 'selectedGunung', 'recentSos', 
            'allGunungs', 'hikerRisks', 'hazardZones', 'sarAssets', 'dutyLogs', 'officers'
        ));
    }

    public function getRiskData(Request $request)
    {
        $riskAnalyzer = app(\App\Services\RiskAnalyzer::class);
        $risks = $riskAnalyzer->analyzeAllActiveHikers();
        $gunungId = $request->query('gunung_id');

        if ($gunungId) {
            $allowedUserIds = SignalPoint::where('gunung_id', $gunungId)
                ->where('created_at', '>=', now()->subHours(24))
                ->distinct()
                ->pluck('user_id')
                ->merge(
                    SosAlert::where('gunung_id', $gunungId)
                        ->whereIn('status', ['pending', 'acknowledged', 'responding'])
                        ->distinct()
                        ->pluck('user_id')
                )
                ->unique()
                ->map(fn ($id) => (string) $id)
                ->flip()
                ->all();

            $risks = collect($risks)
                ->filter(fn ($value, $userId) => isset($allowedUserIds[(string) $userId]))
                ->all();
        }

        return response()->json([
            'success' => true,
            'data' => $risks,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Get signal data for JSON/Ajax
     */
    public function getData(Request $request)
    {
        $gunung_id = $request->query('gunung_id');
        $latestSignalsSub = SignalPoint::selectRaw('user_id, gunung_id, MAX(id) as max_id')
            ->groupBy('user_id', 'gunung_id');

        $query = SignalPoint::joinSub($latestSignalsSub, 'latest', function ($join) {
                $join->on('signal_points.id', '=', 'latest.max_id');
            })
            ->with(['user' => function($q) {
                $q->select('id_user', 'name', 'gender', 'phone_number', 'avatar', 'profile_photo_path', 'hiking_level', 'role')
                  ->with('currentManifest');
            }, 'gunung:id,nama_gunung']);
        
        if ($gunung_id) {
            $query->where('signal_points.gunung_id', $gunung_id);
        }
        
        $hazardZones = $gunung_id ? HazardZone::where('gunung_id', $gunung_id)->where('is_active', true)->get() : collect([]);
        $activeSosUserIds = SosAlert::whereIn('status', ['pending', 'acknowledged', 'responding'])
            ->when($gunung_id, fn ($sosQuery) => $sosQuery->where('gunung_id', $gunung_id))
            ->pluck('user_id')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->all();

        $signals = $query->get()->map(function ($signal) use ($activeSosUserIds) {
            $signal->sos_active = in_array((int) $signal->user_id, $activeSosUserIds, true);
            return $signal;
        });

        return response()->json([
            'signals' => $signals,
            'hazardZones' => $hazardZones
        ]);
    }

    public function getSosData(Request $request)
    {
        $gunung_id = $request->query('gunung_id');

        $user = Auth::user();

        $query = SosAlert::with([
            'user:id_user,name,gender,phone_number,avatar,profile_photo_path',
            'gunung:id,nama_gunung',
            'jalur:id,nama_jalur'
        ])->whereIn('status', ['pending', 'acknowledged', 'responding']);

        if (in_array($user->role, ['sar', 'officer']) && $user->gunung_id) {
            $query->where('gunung_id', $user->gunung_id);
        } elseif ($gunung_id) {
            $query->where('gunung_id', $gunung_id);
        }

        $alerts = $query->latest()->take(50)->get();

        $data = $alerts->map(function ($sos) {
            return [
                'id' => $sos->id,
                'user_id' => $sos->user_id,
                'user_name' => $sos->user?->name,
                'gunung_id' => $sos->gunung_id,
                'gunung_name' => $sos->gunung?->nama_gunung,
                'jalur_id' => $sos->jalur_id,
                'jalur_name' => $sos->jalur?->nama_jalur,
                'latitude' => (float) $sos->latitude,
                'longitude' => (float) $sos->longitude,
                'status' => $sos->status,
                'message' => $sos->message,
                'created_at' => optional($sos->created_at)->toIso8601String(),
                'user_gender' => $sos->user?->gender,
                'user_phone' => $sos->user?->phone_number,
                'user_avatar' => $sos->user?->avatar_url,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Get trajectory (last 10 points) for a specific user
     */
    public function getTrajectory($userId)
    {
        // Kenapa user_id: Kolom di tabel signal_points adalah 'user_id', bukan 'id_user'
        // id_user adalah primary key di tabel users
        $points = SignalPoint::where('user_id', $userId)
            ->latest()
            ->take(20) // Take more for better visualization
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'success' => true,
            'data' => $points
        ]);
    }

    /**
     * Reset/Delete signal data for a specific mountain
     */
    public function reset(Request $request)
    {
        // Debug: Log reset request
        Log::info('Signal Reset Request:', [
            'user' => Auth::user()->name,
            'role' => Auth::user()->role,
            'gunung_id' => $request->input('gunung_id'),
            'user_gunung_id' => Auth::user()->gunung_id
        ]);
        
        $user = Auth::user();
        $gunung_id = $request->input('gunung_id');
        
        // Security: Only allow reset for assigned mountain (SAR/Officer) or all mountains (Admin)
        if ($gunung_id) {
            if (in_array($user->role, ['sar', 'officer']) && $user->gunung_id != $gunung_id) {
                Log::warning('Access denied for user ' . $user->name . ' trying to reset gunung ' . $gunung_id);
                return back()->with('error', 'Anda tidak memiliki akses mereset data gunung ini!');
            }
            
            Log::info('Deleting signals for gunung ' . $gunung_id);
            $deleted = SignalPoint::where('gunung_id', $gunung_id)->delete();
            Log::info('Deleted ' . $deleted . ' signal records for gunung ' . $gunung_id);
            return back()->with('success', "Data sinyal gunung ini berhasil dibersihkan ({$deleted} data).");
        } else {
            // Only Admin can reset ALL data
            if ($user->role !== 'admin') {
                Log::warning('Access denied for user ' . $user->name . ' trying to reset all signals');
                return back()->with('error', 'Hanya admin yang bisa mereset semua data sinyal!');
            }
            
            Log::info('Deleting ALL signals');
            $deleted = SignalPoint::count();
            SignalPoint::truncate(); // DANGER: Deletes ALL
            Log::info('Deleted ' . $deleted . ' signal records (ALL)');
            return back()->with('success', "Semua data sinyal berhasil di-reset ({$deleted} data).");
        }
    }

    /**
     * Store new duty log (Phase 12)
     */
    public function storeDutyLog(Request $request)
    {
        $resolvedGunungId = $request->input('gunung_id') ?: Auth::user()->gunung_id;
        if (!$resolvedGunungId) {
            return back()->with('error', 'Pilih gunung terlebih dahulu sebelum membuat duty log.');
        }

        $request->validate([
            'shift_type' => 'required|in:morning,afternoon,night,emergency',
            'notes' => 'required|string',
            'weather_status' => 'nullable|string',
            'handover_to_user_id' => 'nullable|exists:users,id_user',
            'hiker_count_active' => 'required|integer'
        ]);

        DutyLog::create([
            'user_id' => Auth::id(),
            'gunung_id' => $resolvedGunungId,
            'shift_type' => $request->shift_type,
            'notes' => $request->notes,
            'weather_status' => $request->weather_status,
            'handover_to_user_id' => $request->handover_to_user_id,
            'hiker_count_active' => $request->hiker_count_active
        ]);

        return back()->with('success', 'Log tugas berhasil disimpan dan diverifikasi.');
    }
}
