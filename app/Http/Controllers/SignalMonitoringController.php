<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SignalPoint;
use App\Models\GunungModel;
use App\Models\SosAlert;
use App\Models\HazardZone;
use App\Models\DutyLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class SignalMonitoringController extends Controller
{
    private const ACTIVE_SOS_STATUSES = ['pending', 'acknowledged', 'responding'];
    
    public function getUnifiedHeartbeat(Request $request)
    {
        $gunung_id = $this->resolveAccessibleGunungId($request);
        
        // 1. SIGNAL DATA (Current positions + limited history)
        $signals = $this->latestSignalsQuery($gunung_id)
            ->with(['user' => function($q) {
                $q->select('id_user', 'name', 'username', 'gender', 'phone_number', 'avatar', 'profile_photo_path', 'hiking_level', 'role',
                          'blood_type', 'allergies', 'medical_history', 'emergency_contact_name', 'emergency_contact_phone', 'weight', 'height');
            }])
            ->get();

        // 2. SOS DATA (same shape as /monitoring/sos-data for dashboard JS)
        $sosQuery = SosAlert::with([
            'user:id_user,name,username,gender,phone_number,avatar,profile_photo_path,blood_type,allergies,medical_history,emergency_contact_name,emergency_contact_phone,weight,height',
            'gunung:id,nama_gunung',
            'jalur:id,nama_jalur',
        ])
            ->whereIn('status', self::ACTIVE_SOS_STATUSES);
        if ($gunung_id) {
            $sosQuery->where('gunung_id', $gunung_id);
        }
        $sosPayload = $this->mapSosAlertsForMonitoring($sosQuery->latest()->get());

        // 3. RISK DATA (AI Analytics)
        $riskAnalyzer = app(\App\Services\RiskAnalyzer::class);
        $allRisks = $riskAnalyzer->analyzeAllActiveHikers();
        $risks = $this->filterRisksByGunung($allRisks, $gunung_id);

        // 4. DUTY LOGS (Latest 5 for small feed)
        $dutyLogsQuery = DutyLog::with('user');
        if ($gunung_id) { $dutyLogsQuery->where('gunung_id', $gunung_id); }
        $dutyLogs = $dutyLogsQuery->latest()->take(5)->get()->map(function($log) {
            return [
                'id' => $log->id,
                'user_name' => $log->user?->name ?? 'System',
                'notes' => $log->notes,
                'time_ago' => $log->created_at->diffForHumans()
            ];
        });

        return response()->json([
            'success' => true,
            'signals' => $signals,
            'sos' => $sosPayload,
            'risks' => $risks,
            'dutyLogs' => $dutyLogs,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Latest signal point per user+gunung, only for active trips or users with an open SOS.
     * Avoids INNER JOIN-only manifest filter that hid hikers during status mismatch or SOS-only cases.
     */
    private function latestSignalsQuery(?int $gunungId)
    {
        $latestSignalsSub = SignalPoint::selectRaw('user_id, gunung_id, MAX(id) as max_id')
            ->groupBy('user_id', 'gunung_id');

        $q = SignalPoint::joinSub($latestSignalsSub, 'latest', function ($join) {
            $join->on('signal_points.id', '=', 'latest.max_id');
        })
            ->whereNotIn('signal_points.status', ['FINISHED', 'CHECKOUT', 'ARRIVED'])
            ->where(function ($w) {
                $w->whereExists(function ($sub) {
                    $sub->selectRaw('1')
                        ->from('hiker_manifests')
                        ->whereColumn('hiker_manifests.user_id', 'signal_points.user_id')
                        ->whereIn('hiker_manifests.status', ['hiking', 'overdue', 'booked']);
                })->orWhereExists(function ($sub) {
                    $sub->selectRaw('1')
                        ->from('sos_alerts')
                        ->whereColumn('sos_alerts.user_id', 'signal_points.user_id')
                        ->whereIn('sos_alerts.status', self::ACTIVE_SOS_STATUSES);
                });
            });

        if ($gunungId) {
            $q->where('signal_points.gunung_id', $gunungId);
        }

        return $q;
    }

    /**
     * @param Collection<int,SosAlert> $alerts
     * @return array<int,array<string,mixed>>
     */
    private function mapSosAlertsForMonitoring(Collection $alerts): array
    {
        return $alerts->map(function (SosAlert $sos) {
            $displayName = $sos->user?->name
                ?: $sos->user?->username
                ?: ('Pendaki #' . (string) $sos->user_id);

            return [
                'id' => $sos->id,
                'user_id' => $sos->user_id,
                'user_name' => $displayName,
                'gunung_id' => $sos->gunung_id,
                'gunung_name' => $sos->gunung?->nama_gunung,
                'jalur_id' => $sos->jalur_id,
                'jalur_name' => $sos->jalur?->nama_jalur,
                'latitude' => (float) $sos->latitude,
                'longitude' => (float) $sos->longitude,
                'status' => $sos->status,
                'message' => $sos->message,
                'altitude' => $sos->altitude,
                'audio_note' => $sos->audio_note ? \Illuminate\Support\Facades\Storage::url($sos->audio_note) : null,
                'battery_level' => $sos->battery_level,
                'created_at' => optional($sos->created_at)->toIso8601String(),
                'user_gender' => $sos->user?->gender,
                'user_phone' => $sos->user?->phone_number,
                'user_avatar' => $sos->user?->avatar_url,
                'blood_type' => $sos->user?->blood_type,
                'allergies' => $sos->user?->allergies,
                'medical_history' => $sos->user?->medical_history,
                'emergency_contact_name' => $sos->user?->emergency_contact_name,
                'emergency_contact_phone' => $sos->user?->emergency_contact_phone,
            ];
        })->values()->all();
    }

    private function resolveAccessibleGunungId(Request $request): ?int
    {
        $user = Auth::user();
        $requestedGunungId = $request->query('gunung_id') ?? $request->input('gunung_id');

        if (in_array($user->role, ['officer', 'sar'], true) && $user->gunung_id) {
            return (int) $user->gunung_id;
        }

        if ($requestedGunungId === null || $requestedGunungId === '') {
            return null;
        }

        $id = (int) $requestedGunungId;

        return $id > 0 ? $id : null;
    }

    private function filterRisksByGunung(array $risks, ?int $gunungId): array
    {
        if (!$gunungId) {
            return $risks;
        }

        $allowedUserIds = SignalPoint::where('gunung_id', $gunungId)
            ->where('created_at', '>=', now()->subHours(24))
            ->distinct()
            ->pluck('user_id')
            ->merge(
                SosAlert::where('gunung_id', $gunungId)
                    ->whereIn('status', self::ACTIVE_SOS_STATUSES)
                    ->distinct()
                    ->pluck('user_id')
            )
            ->unique()
            ->map(fn ($id) => (string) $id)
            ->flip()
            ->all();

        return collect($risks)
            ->filter(fn ($value, $userId) => isset($allowedUserIds[(string) $userId]))
            ->all();
    }

    /**
     * Show signal monitoring dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $gunung_id = $this->resolveAccessibleGunungId($request);
        
        $gunungs = in_array($user->role, ['officer', 'sar'], true) && $user->gunung_id
            ? GunungModel::where('id', $user->gunung_id)->get()
            : GunungModel::all();
        $allGunungs = $gunungs; // Pastikan variabel untuk marker peta tersedia
        
        // Fetch Signals (Latest position per user)
        $signals = $this->latestSignalsQuery($gunung_id)
            ->with(['user' => function($q) {
                $q->select('id_user', 'name', 'username', 'gender', 'phone_number', 'avatar', 'profile_photo_path', 'hiking_level', 'role',
                          'blood_type', 'allergies', 'medical_history', 'emergency_contact_name', 'emergency_contact_phone', 'weight', 'height');
            }, 'gunung:id,nama_gunung'])
            ->get();

        // Fetch ACTIVE SOS Alerts (Pending/Responding) for Sidebar
        $sosQuery = \App\Models\SosAlert::with(['user', 'gunung', 'jalur'])
            ->whereIn('status', self::ACTIVE_SOS_STATUSES);
        if ($gunung_id) {
            $sosQuery->where('gunung_id', $gunung_id);
        }
        $recentSos = $sosQuery->latest()->get();

        $selectedGunung = $gunung_id ? GunungModel::find($gunung_id) : null;
        
        // AI Risk Analysis
        $riskAnalyzer = app(\App\Services\RiskAnalyzer::class);
        $hikerRisks = $this->filterRisksByGunung($riskAnalyzer->analyzeAllActiveHikers(), $gunung_id);

        // Fetch Hazard Zones for the selected mountain
        $hazardZones = $gunung_id ? HazardZone::where('gunung_id', $gunung_id)->where('is_active', true)->get() : collect([]);

        // Duty logs (SAR asset inventory tab removed from UI — adventure hub freeze)
        $dutyLogsQuery = DutyLog::with(['user', 'handoverTo']);

        if ($gunung_id) {
            $dutyLogsQuery->where('gunung_id', $gunung_id);
        }

        $dutyLogs = $dutyLogsQuery->latest()->take(20)->get();

        // Fetch eligible officers for handover (assigned to same mountain)
        $officers = $gunung_id ? \App\Models\User::where('gunung_id', $gunung_id)
            ->whereIn('role', ['officer', 'sar'])
            ->where('id_user', '!=', Auth::id())
            ->get() : collect([]);
        
        // Fetch Jalurs (GPX Paths) for the selected mountain
        $jalurs = $gunung_id ? \App\Models\JalurModel::where('gunung_id', $gunung_id)->get() : collect([]);
        
        // Fetch Checkpoints (including verified trail reports and water sources converted to virtual checkpoints)
        $checkpoints = $gunung_id ? \App\Models\CheckpointModel::whereIn('jalur_id', $jalurs->pluck('id'))->get() : collect([]);
        
        if ($gunung_id) {
            $verifiedReports = \App\Models\ReportModel::where('gunung_id', $gunung_id)->where('status', 'verified')->get()->map(function($r) {
                return [
                    'id' => 'report_'.$r->id,
                    'jalur_id' => $r->jalur_id,
                    'nama_checkpoint' => 'Laporan Kondisi',
                    'latitude' => $r->latitude,
                    'longitude' => $r->longitude,
                    'type' => 'trail_report',
                    'description' => $r->laporan,
                    'altitude' => null
                ];
            });

            $verifiedWater = \App\Models\WaterSource::where('gunung_id', $gunung_id)->where('is_verified', 1)->get()->map(function($w) {
                return [
                    'id' => 'water_'.$w->id,
                    'jalur_id' => $w->jalur_id,
                    'nama_checkpoint' => $w->nama_lokasi,
                    'latitude' => $w->latitude,
                    'longitude' => $w->longitude,
                    'type' => 'water_source',
                    'description' => 'Status Air: ' . strtoupper($w->status),
                    'altitude' => null
                ];
            });

            $checkpoints = collect($checkpoints->toArray())
                ->merge($verifiedReports)
                ->merge($verifiedWater);
        }
        
        return view('monitoring.signal', compact(
            'signals', 'gunungs', 'gunung_id', 'selectedGunung', 'recentSos',
            'allGunungs', 'hikerRisks', 'hazardZones', 'dutyLogs', 'officers', 'jalurs', 'checkpoints'
        ));
    }

    public function getRiskData(Request $request)
    {
        $riskAnalyzer = app(\App\Services\RiskAnalyzer::class);
        $gunungId = $this->resolveAccessibleGunungId($request);
        $risks = $this->filterRisksByGunung($riskAnalyzer->analyzeAllActiveHikers(), $gunungId);
        $aiEnabled = method_exists($riskAnalyzer, 'isAiEnabled') ? $riskAnalyzer->isAiEnabled() : false;
        $aiProvider = method_exists($riskAnalyzer, 'aiProvider') ? $riskAnalyzer->aiProvider() : 'none';

        return response()->json([
            'success' => true,
            'data' => $risks,
            'meta' => [
                'ai_enabled' => (bool) $aiEnabled,
                'ai_provider' => $aiProvider,
            ],
            'timestamp' => now()->toIso8601String()
        ]);
    }

    public function getTrails(Request $request)
    {
        $gunungId = $this->resolveAccessibleGunungId($request);
        $jalurs = $gunungId ? \App\Models\JalurModel::where('gunung_id', $gunungId)->get(['id', 'nama_jalur', 'path_json']) : collect([]);
        
        $checkpoints = collect([]);
        if ($gunungId) {
            $jalurIds = $jalurs->pluck('id');
            $checkpoints = \App\Models\CheckpointModel::whereIn('jalur_id', $jalurIds)->get();
            
            // Add virtual checkpoints from reports and water sources
            $verifiedReports = \App\Models\ReportModel::where('gunung_id', $gunungId)->where('status', 'verified')->get()->map(function($r) {
                return [
                    'id' => 'report_'.$r->id,
                    'jalur_id' => $r->jalur_id,
                    'nama_checkpoint' => 'Laporan Jalur',
                    'latitude' => $r->latitude,
                    'longitude' => $r->longitude,
                    'type' => 'trail_report',
                    'description' => $r->laporan,
                ];
            });

            $verifiedWater = \App\Models\WaterSource::where('gunung_id', $gunungId)->where('is_verified', 1)->get()->map(function($w) {
                return [
                    'id' => 'water_'.$w->id,
                    'jalur_id' => $w->jalur_id,
                    'nama_checkpoint' => $w->nama_lokasi,
                    'latitude' => $w->latitude,
                    'longitude' => $w->longitude,
                    'type' => 'water_source',
                    'description' => 'Status Air: ' . strtoupper($w->status),
                ];
            });

            $checkpoints = $checkpoints->concat($verifiedReports)->concat($verifiedWater);
        }

        return response()->json([
            'success' => true,
            'data' => $jalurs,
            'checkpoints' => $checkpoints
        ]);
    }

    /**
     * Get signal data for JSON/Ajax
     */
    public function getData(Request $request)
    {
        $gunung_id = $this->resolveAccessibleGunungId($request);

        $query = $this->latestSignalsQuery($gunung_id)
            ->with(['user' => function($q) {
                $q->select('id_user', 'name', 'username', 'gender', 'phone_number', 'avatar', 'profile_photo_path', 'hiking_level', 'role',
                          'blood_type', 'allergies', 'medical_history', 'emergency_contact_name', 'emergency_contact_phone', 'weight', 'height');
            }, 'gunung:id,nama_gunung']);
        
        $hazardZones = $gunung_id ? HazardZone::where('gunung_id', $gunung_id)->where('is_active', true)->get() : collect([]);
        $activeSosUserIds = SosAlert::whereIn('status', self::ACTIVE_SOS_STATUSES)
            ->when($gunung_id, fn ($sosQuery) => $sosQuery->where('gunung_id', $gunung_id))
            ->pluck('user_id')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->all();

        $signals = $query->get();
        $userIds = $signals->pluck('user_id')->unique();

        // 🚀 OPTIMIZATION: Fetch all histories in one query instead of N+1
        $histories = \App\Models\SignalPoint::whereIn('user_id', $userIds)
            ->where('created_at', '>=', now()->subHours(4))
            ->orderBy('created_at', 'asc')
            ->get()
            ->groupBy('user_id');

        $signals->map(function ($signal) use ($activeSosUserIds, $histories) {
            $signal->sos_active = in_array((int) $signal->user_id, $activeSosUserIds, true);
            
            // Get history from pre-fetched collection
            $userHistory = $histories->get($signal->user_id) ?? collect([]);
            $signal->history = $userHistory->take(30)->map(function ($hist) {
                return [
                    'lng' => (float)$hist->longitude,
                    'lat' => (float)$hist->latitude
                ];
            });

            return $signal;
        });

        $jalurs = $gunung_id ? \App\Models\JalurModel::where('gunung_id', $gunung_id)->get(['id', 'nama_jalur', 'path_json']) : collect([]);

        return response()->json([
            'signals' => $signals,
            'hazardZones' => $hazardZones,
            'jalurs' => $jalurs
        ]);
    }

    public function getSosData(Request $request)
    {
        $gunung_id = $this->resolveAccessibleGunungId($request);

        $query = SosAlert::with([
            'user:id_user,name,username,gender,phone_number,avatar,profile_photo_path,blood_type,allergies,medical_history,emergency_contact_name,emergency_contact_phone,weight,height',
            'gunung:id,nama_gunung',
            'jalur:id,nama_jalur'
        ])->whereIn('status', self::ACTIVE_SOS_STATUSES);

        if ($gunung_id) {
            $query->where('gunung_id', $gunung_id);
        }

        $alerts = $query->latest()->take(50)->get();

        $data = $this->mapSosAlertsForMonitoring($alerts);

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
        $user = Auth::user();
        $latestPoint = SignalPoint::where('user_id', $userId)->latest()->first();

        if (!$latestPoint) {
            return response()->json([
                'success' => false,
                'message' => 'Trajectory tidak ditemukan untuk user ini.'
            ], 404);
        }

        if (in_array($user->role, ['sar', 'officer'], true) && $user->gunung_id && (int) $user->gunung_id !== (int) $latestPoint->gunung_id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke trajectory user di gunung lain.'
            ], 403);
        }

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
        $resolvedGunungId = $this->resolveAccessibleGunungId($request);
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

    public function getDutyLogs(Request $request)
    {
        $gunung_id = $this->resolveAccessibleGunungId($request);
        $query = DutyLog::with(['user', 'handoverTo']);
        
        if ($gunung_id) {
            $query->where('gunung_id', $gunung_id);
        }
        
        $logs = $query->latest()->take(20)->get()->map(function($log) {
            return [
                'id' => $log->id,
                'user_name' => $log->user?->name ?? 'Unknown Officer',
                'user_avatar' => $log->user?->avatar_url,
                'shift_type' => $log->shift_type,
                'notes' => $log->notes,
                'weather_status' => $log->weather_status,
                'hiker_count_active' => $log->hiker_count_active,
                'handover_name' => $log->handoverTo?->name,
                'time_ago' => $log->created_at->diffForHumans()
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }
}
