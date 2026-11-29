<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SosAlert;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SosController extends Controller
{
    private const ACTIVE_SOS_STATUSES = ['pending', 'acknowledged', 'responding'];

    /**
     * Tampilkan Dashboard Monitoring SOS
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            Log::warning('⛔ Unauthenticated access attempt to SOS Center');
            return redirect('/login')->with('error', 'Anda harus login terlebih dahulu.');
        }
        
        if (!in_array($user->role, ['admin', 'officer'])) {
            Log::warning('⛔ Unauthorized access attempt', [
                'user' => $user->name,
                'role' => $user->role
            ]);
            return redirect('/dashboard')->with('error', 'Akses ditolak. Hanya staff yang bisa mengakses SOS Center.');
        }

        // Base scope query (filtered by gunung if Officer)
        $baseQuery = SosAlert::query();
        if ($user->role === 'officer' && $user->gunung_id) {
            $baseQuery->where('gunung_id', $user->gunung_id);

            Log::info('🔍 Filtered SOS by gunung', [
                'user' => $user->name,
                'gunung_id' => $user->gunung_id
            ]);
        }

        // Statistik Ringkas langsung dari DB (tanpa load seluruh riwayat ke memori)
        $stats = [
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'responding' => (clone $baseQuery)->where('status', 'responding')->count(),
            'resolved' => (clone $baseQuery)->where('status', 'resolved')->count(),
        ];

        // Paginated Active Alerts, diurutkan dari priority_score tertinggi lalu terbaru
        $alerts = (clone $baseQuery)
            ->with(['user', 'gunung', 'jalur', 'handler'])
            ->whereIn('status', self::ACTIVE_SOS_STATUSES)
            ->orderByDesc('priority_score')
            ->latest()
            ->paginate(25);

        Log::info('📊 SOS Dashboard loaded', [
            'total_alerts' => $alerts->total(),
            'user' => $user->name
        ]);

        // Ambil list personil Officer (untuk delegasi)
        $availableOfficers = User::where('role', 'officer');
        if ($user->role === 'officer' && $user->gunung_id) {
            $availableOfficers->where('gunung_id', $user->gunung_id);
        }
        $availableOfficers = $availableOfficers->get(['id_user', 'name', 'role', 'gunung_id']);

        return view('sos.index', compact('alerts', 'stats', 'availableOfficers'));
    }

    /**
     * Bulk Update Status Penanganan SOS (untuk penanganan mass-SOS)
     */
    public function bulkUpdate(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'officer'])) {
            return redirect('/dashboard')->with('error', 'Akses ditolak.');
        }

        $validated = $request->validate([
            'sos_ids' => 'required|array|min:1',
            'sos_ids.*' => 'integer|exists:sos_alerts,id',
            'status' => 'required|in:pending,acknowledged,responding,resolved,false_alarm',
            'officer_id' => 'nullable|exists:users,id_user',
            'handler_notes' => 'nullable|string|max:1000',
        ]);

        $query = SosAlert::whereIn('id', $validated['sos_ids']);
        if ($user->role === 'officer' && $user->gunung_id) {
            $query->where('gunung_id', $user->gunung_id);
        }

        $updates = [
            'status' => $validated['status'],
            'handled_by' => $validated['officer_id'] ?? $user->id_user,
        ];

        if (!empty($validated['handler_notes'])) {
            $updates['handler_notes'] = $validated['handler_notes'];
        }
        if (in_array($validated['status'], ['resolved', 'false_alarm'])) {
            $updates['resolved_at'] = now();
        } else {
            $updates['resolved_at'] = null;
        }

        $updatedCount = $query->update($updates);

        Log::info('🚨 BULK SOS UPDATE', [
            'count' => $updatedCount,
            'status' => $validated['status'],
            'by' => $user->name,
        ]);

        return redirect()->back()->with('success', "✅ {$updatedCount} SOS berhasil diperbarui menjadi " . strtoupper($validated['status']) . ".");
    }

    /**
     * Update Status Penanganan SOS
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            // ===== AMBIL USER TERLEBIH DAHULU =====
            $user = Auth::user();
            
            if (!$user) {
                Log::warning('⛔ User session expired or not authenticated', [
                    'sos_id' => $id
                ]);
                return redirect('/login')->with('error', 'Session expired, silakan login ulang.');
            }
            
            // ===== LOGGING AWAL =====
            Log::info('🚨 SOS UPDATE REQUEST', [
                'sos_id' => $id,
                'new_status' => $request->status,
                'auth_user_id' => $user->id_user,
                'auth_user_name' => $user->name,
            ]);
            
            // ===== AMBIL DATA SOS =====
            $sos = SosAlert::with(['user', 'handler'])->findOrFail($id);
            
            Log::info('📋 SOS STATE BEFORE UPDATE', [
                'sos_id' => $sos->id,
                'current_status' => $sos->status,
                'current_handler_id' => $sos->handled_by,
                'user_id' => $sos->user_id,
                'gunung_id' => $sos->gunung_id
            ]);

            // ===== VALIDASI AKSES =====
            if ($user->role === 'officer' && $user->gunung_id != $sos->gunung_id) {
                Log::warning('⛔ ACCESS DENIED', [
                    'handler_name' => $user->name,
                    'handler_gunung' => $user->gunung_id,
                    'sos_gunung' => $sos->gunung_id
                ]);
                return back()->with('error', 'Anda tidak memiliki akses ke area operasi ini!');
            }

            // ===== VALIDASI INPUT =====
            $validated = $request->validate([
                'status' => 'required|in:pending,acknowledged,responding,resolved,false_alarm',
                'handler_notes' => 'nullable|string|max:1000',
                'officer_id' => 'nullable|exists:users,id_user'
            ]);

            $selectedOfficerId = $validated['officer_id'] ?? null;
            if ($selectedOfficerId) {
                $officerQuery = User::where('id_user', $selectedOfficerId)
                    ->where('role', 'officer');

                if ($user->role === 'officer' && $user->gunung_id) {
                    $officerQuery->where('gunung_id', $user->gunung_id);
                }

                if (!$officerQuery->exists()) {
                    return back()->withErrors([
                        'officer_id' => 'Petugas yang dipilih tidak valid untuk area operasi ini.'
                    ])->withInput();
                }
            }
            
            Log::info('✅ VALIDASI PASSED', [
                'status' => $validated['status'],
                'handler_notes' => $validated['handler_notes'] ?? null,
            ]);

            // ===== PREPARE DATA UPDATE =====
            $data = [
                'status' => $validated['status'],
                'handler_notes' => $validated['handler_notes'] ?? null
            ];

            // ===== ASSIGN HANDLER (MANUAL DISPATCH OR SELF-ASSIGN) =====
            if ($selectedOfficerId) {
                $data['handled_by'] = $selectedOfficerId;
                
                // Jika didelegasikan, otomatis status jadi Responding kalau sebelumnya Pending
                if ($sos->status === 'pending' && !in_array($validated['status'], ['resolved', 'false_alarm'], true)) {
                    $data['status'] = 'responding';
                }

                if (!$sos->acknowledged_at) {
                    $data['acknowledged_at'] = now();
                }

                Log::info('👤 DISPATCHED TO OFFICER', [
                    'officer_id' => $selectedOfficerId,
                    'dispatched_by' => $user->name
                ]);
            } elseif (in_array($validated['status'], ['acknowledged', 'responding'], true) && !$sos->handled_by) {
                // Self-assign if processing without explicit delegation
                $data['handled_by'] = $user->id_user; 
                $data['acknowledged_at'] = now();
                
                Log::info('👤 SELF-ASSIGNED BY HANDLER', [
                    'handler_id_user' => $user->id_user,
                    'handler_name' => $user->name
                ]);
            }

            // ===== MARK RESOLVED =====
            if (in_array($validated['status'], ['resolved', 'false_alarm'], true)) {
                $data['resolved_at'] = now();
                
                Log::info('✅ MARKED AS RESOLVED', [
                    'final_status' => $validated['status']
                ]);
            }

            // ===== LOG DATA BEFORE UPDATE =====
            Log::info('💾 DATA TO UPDATE', $data);
            
            // ===== EXECUTE UPDATE =====
            $saved = $sos->fill($data)->save();

            if ($saved) {
                Log::info('✅ SOS STATUS UPDATED SUCCESSFULLY', [
                    'sos_id' => $sos->id,
                    'new_status' => $sos->status
                ]);

                // --- FCM NOTIFICATION TRIGGER (Dual: Victim & Responder) ---
                try {
                    $credentialsPath = storage_path('firebase-adminsdk.json');
                    if (file_exists($credentialsPath)) {
                        $factory = (new \Kreait\Firebase\Factory)->withServiceAccount($credentialsPath);
                        $messaging = $factory->createMessaging();

                        // 1. Notify Victim (Status Update)
                        $fcmToken = $sos->user->fcm_token;
                        if ($fcmToken) {
                            $statusMsg = [
                                'acknowledged' => 'Sinyal SOS Anda telah diterima oleh Dispatch Center.',
                                'responding' => 'Tim Petugas sedang menuju lokasi Anda. Tetap tenang!',
                                'resolved' => 'Keadaan darurat dinyatakan selesai. Tetap waspada.',
                                'false_alarm' => 'Sinyal SOS Anda ditandai sebagai false alarm oleh petugas.',
                            ][$sos->status] ?? 'Status SOS Anda telah diperbaharui.';

                            $notif = \Kreait\Firebase\Messaging\Notification::create('Update Status SOS', $statusMsg);
                            $msg = \Kreait\Firebase\Messaging\CloudMessage::withTarget('token', $fcmToken)
                                ->withNotification($notif)
                                ->withData(['type' => 'sos_update', 'sos_id' => (string)$sos->id, 'status' => $sos->status]);
                            
                            $messaging->send($msg);
                            Log::info('🔔 FCM Status Update sent to Victim', ['to' => $sos->user->name]);
                        }

                        // 2. Notify Officer (Dispatch Notification)
                        if ($sos->handled_by && $sos->handler) {
                            $offToken = $sos->handler->fcm_token;
                            if ($offToken) {
                                $offMsg = "🚨 PENUGASAN BARU: Segera menuju lokasi " . ($sos->user->name ?? 'Pendaki') . " di " . ($sos->gunung->nama_gunung ?? 'Gunung') . "!";
                                $notifOff = \Kreait\Firebase\Messaging\Notification::create('Tugas Penyelamatan SOS', $offMsg);
                                $msgOff = \Kreait\Firebase\Messaging\CloudMessage::withTarget('token', $offToken)
                                    ->withNotification($notifOff)
                                    ->withData(['type' => 'sos_dispatch', 'sos_id' => (string)$sos->id]);
                                
                                $messaging->send($msgOff);
                                Log::info('🔔 FCM Dispatch sent to Officer', ['to' => $sos->handler->name]);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('❌ FCM Error: ' . $e->getMessage());
                }

                return redirect()->back()->with('success', 'Status SOS berhasil diperbaharui menjadi ' . strtoupper($sos->status));
            } else {
                Log::error('❌ FAILED TO SAVE SOS MODEL', ['sos_id' => $id]);
                return redirect()->back()->with('error', 'Gagal menyimpan perubahan ke database.');
            }
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('❌ SOS NOT FOUND', ['sos_id' => $id]);
            return back()->with('error', 'Data SOS tidak ditemukan!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ VALIDATION ERROR', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error('❌ UPDATE FAILED', [
                'sos_id' => $id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Hapus SOS Alert
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return redirect('/login')->with('error', 'Session expired, silakan login ulang.');
            }
            
            $sos = SosAlert::findOrFail($id);
            
            Log::info('🗑️ SOS DELETE REQUEST', [
                'sos_id' => $id,
                'requester_id' => $user->id_user,
                'requester_name' => $user->name,
                'requester_role' => $user->role
            ]);
            
            if ($user->role === 'admin') {
                // Admin bisa delete semua
            } elseif ($user->role === 'officer') {
                if ($user->gunung_id != $sos->gunung_id) {
                    Log::warning('⛔ DELETE ACCESS DENIED', ['handler_name' => $user->name]);
                    return back()->with('error', 'Anda tidak memiliki akses untuk menghapus SOS ini!');
                }
            } else {
                return back()->with('error', 'Anda tidak memiliki izin untuk menghapus SOS!');
            }
            
            $sosId = $sos->id;
            $sos->delete();
            
            Log::info('✅ SOS DELETED', ['sos_id' => $sosId, 'deleted_by' => $user->name]);
            
            return redirect()->route('sos.index')
                ->with('success', '✅ SOS #' . $sosId . ' berhasil dihapus.');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('❌ SOS NOT FOUND FOR DELETE', ['sos_id' => $id]);
            return back()->with('error', 'Data SOS tidak ditemukan!');
        } catch (\Exception $e) {
            Log::error('❌ DELETE FAILED', ['sos_id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}
