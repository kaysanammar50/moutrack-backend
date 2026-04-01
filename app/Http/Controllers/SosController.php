<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SosAlert;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SosController extends Controller
{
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
        
        if (!in_array($user->role, ['admin', 'officer', 'sar'])) {
            Log::warning('⛔ Unauthorized access attempt', [
                'user' => $user->name,
                'role' => $user->role
            ]);
            return redirect('/dashboard')->with('error', 'Akses ditolak. Hanya staff yang bisa mengakses SOS Center.');
        }

        // Query dengan eager loading relasi
        $query = SosAlert::with(['user', 'gunung', 'jalur', 'handler'])
            ->latest();

        // Filter berdasarkan gunung jika SAR/Officer
        if (in_array($user->role, ['sar', 'officer']) && $user->gunung_id) {
            $query->where('gunung_id', $user->gunung_id);
            
            Log::info('🔍 Filtered SOS by gunung', [
                'user' => $user->name,
                'gunung_id' => $user->gunung_id
            ]);
        }

        $allAlerts = $query->get();
        
        // Pisahkan Alert Aktif dan Riwayat
        $alerts = $allAlerts->whereIn('status', ['pending', 'acknowledged', 'responding']);
        $history = $allAlerts->whereIn('status', ['resolved', 'false_alarm']);
        
        Log::info('📊 SOS Dashboard loaded', [
            'total_alerts' => $alerts->count(),
            'user' => $user->name
        ]);
        
        // Statistik Ringkas
        $stats = [
            'pending' => $alerts->where('status', 'pending')->count(),
            'responding' => $alerts->where('status', 'responding')->count(),
            'resolved' => $history->where('status', 'resolved')->count(),
        ];

        // Ambil list personil SAR/Officer (untuk delegasi)
        $availableOfficers = User::whereIn('role', ['officer', 'sar']);
        if (in_array($user->role, ['sar', 'officer']) && $user->gunung_id) {
            $availableOfficers->where('gunung_id', $user->gunung_id);
        }
        $availableOfficers = $availableOfficers->get(['id_user', 'name', 'role', 'gunung_id']);

        return view('sos.index', compact('alerts', 'history', 'stats', 'availableOfficers'));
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
            if (in_array($user->role, ['sar', 'officer']) && $user->gunung_id != $sos->gunung_id) {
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
                'handler_notes' => 'nullable|string|max:1000'
            ]);
            
            Log::info('✅ VALIDASI PASSED', [
                'status' => $validated['status'],
                'handler_notes' => $validated['handler_notes'] ?? null,
            ]);

            // ===== PREPARE DATA UPDATE =====
            $data = [
                'status' => $request->status,
                'handler_notes' => $request->handler_notes
            ];

            // ===== ASSIGN HANDLER (MANUAL DISPATCH OR SELF-ASSIGN) =====
            if ($request->officer_id) {
                $data['handled_by'] = $request->officer_id;
                
                // Jika didelegasikan, otomatis status jadi Responding kalau sebelumnya Pending
                if ($sos->status === 'pending' && !in_array($request->status, ['resolved', 'false_alarm'])) {
                    $data['status'] = 'responding';
                }

                if (!$sos->acknowledged_at) {
                    $data['acknowledged_at'] = now();
                }

                Log::info('👤 DISPATCHED TO OFFICER', [
                    'officer_id' => $request->officer_id,
                    'dispatched_by' => $user->name
                ]);
            } elseif (in_array($request->status, ['acknowledged', 'responding']) && !$sos->handled_by) {
                // Self-assign if processing without explicit delegation
                $data['handled_by'] = $user->id_user; 
                $data['acknowledged_at'] = now();
                
                Log::info('👤 SELF-ASSIGNED BY HANDLER', [
                    'handler_id_user' => $user->id_user,
                    'handler_name' => $user->name
                ]);
            }

            // ===== MARK RESOLVED =====
            if (in_array($request->status, ['resolved', 'false_alarm'])) {
                $data['resolved_at'] = now();
                
                Log::info('✅ MARKED AS RESOLVED', [
                    'final_status' => $request->status
                ]);
            }

            // ===== LOG DATA BEFORE UPDATE =====
            Log::info('💾 DATA TO UPDATE', $data);
            
            // ===== EXECUTE UPDATE =====
            $updateResult = $sos->update($data);
            
            // ===== UPDATE STATUS =====
            $sos->status = $request->status;
            
            // Set handler only if picking up (pending -> responding)
            if ($request->status == 'responding' && !$sos->handled_by) {
                $sos->handled_by = $user->id_user; // Ensure using id_user from auth
                Log::info('👮 Assigned Handler', ['sos_id' => $sos->id, 'handler_id' => $user->id_user]);
            }
            
            // Clear handler if resolving? (Optional, maybe keep for record)
            // if ($request->status == 'resolved') { ... }

            // FORCE SAVE
            $saved = $sos->save();

            if ($saved) {
                Log::info('✅ SOS STATUS UPDATED SUCCESSFULLY', [
                    'sos_id' => $sos->id,
                    'new_status' => $sos->status
                ]);
                
                // --- FCM NOTIFICATION TRIGGER (REAL-TIME FEEDBACK) ---
                try {
                     $fcmToken = $sos->user->fcm_token;
                     if ($fcmToken) {
                         $credentialsPath = storage_path('firebase-adminsdk.json');
                         if (file_exists($credentialsPath)) {
                             $factory = (new \Kreait\Firebase\Factory)->withServiceAccount($credentialsPath);
                             $messaging = $factory->createMessaging();
                             
                             $statusMsg = [
                                 'acknowledged' => 'Sinyal SOS Anda telah diterima oleh Dispatch Center.',
                                 'responding' => 'Tim SAR/Petugas sedang menuju lokasi Anda. Tetap tenang!',
                                 'resolved' => 'Keadaan darurat dinyatakan selesai. Tetap waspada.',
                             ][$sos->status] ?? 'Status SOS Anda telah diperbaharui.';

                             $notification = \Kreait\Firebase\Messaging\Notification::create('Update Status SOS', $statusMsg);
                             $message = \Kreait\Firebase\Messaging\CloudMessage::withTarget('token', $fcmToken)
                                 ->withNotification($notification)
                                 ->withData([
                                     'type' => 'sos_update',
                                     'sos_id' => (string)$sos->id,
                                     'status' => $sos->status
                                 ]);
                             
                             $messaging->send($message);
                             Log::info('🔔 FCM Status Update sent', ['to' => $sos->user->name, 'status' => $sos->status]);
                         }
                     }
                } catch (\Exception $e) {
                    Log::error('❌ FCM Error: ' . $e->getMessage());
                }

                return redirect()->back()->with('success', 'Status SOS berhasil diperbaharui menjadi ' . strtoupper($request->status));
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
            } elseif (in_array($user->role, ['officer', 'sar'])) {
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
