<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SosAlert;
use App\Models\User;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;

/**
 * ============================================
 * API SOS CONTROLLER
 * ============================================
 *
 * Endpoint untuk fitur SOS darurat:
 * - POST /api/sos: Kirim SOS baru
 * - GET /api/sos/active: Cek SOS aktif user
 * - PUT /api/sos/{id}/cancel: Batalkan SOS
 *
 * FCM INTEGRATION:
 * - Kirim push notification ke SAR saat SOS baru masuk
 * - Topic: sos_alerts_{gunung_id} atau sos_alerts_all
 */
class ApiSOSController extends Controller
{
    /**
     * Kirim SOS Alert baru
     *
     * POST /api/sos
     *
     * Body:
     * - latitude: required
     * - longitude: required
     * - altitude: optional
     * - gunung_id: optional
     * - jalur_id: optional
     * - message: optional
     * - battery_level: optional
     * - network_type: optional
     * - is_offline_queued: optional (boolean)
     */
    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user = auth()->user();

        // ============================================
        // 🛡️ ANTI-SPAM: Cek SOS aktif & cooldown
        // ============================================

        // 1. Tolak jika sudah ada SOS aktif (pending/acknowledged/responding)
        $existingActive = SosAlert::where('user_id', $user->id_user)
            ->active()
            ->exists();

        if ($existingActive) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki SOS aktif. Batalkan dulu sebelum mengirim yang baru.'
            ], 429); // HTTP 429 = Too Many Requests
        }

        // 2. Cooldown 5 menit setelah SOS terakhir (resolved/false_alarm)
        // 🛡️ FIX: Untuk offline-queued SOS, gunakan timestamp dari client
        $cooldownFrom = ($request->is_offline_queued && $request->queued_at) 
            ? \Carbon\Carbon::parse($request->queued_at) 
            : now();
        
        $recentSos = SosAlert::where('user_id', $user->id_user)
            ->where('created_at', '>=', $cooldownFrom->subMinutes(5))
            ->exists();

        if ($recentSos) {
            return response()->json([
                'success' => false,
                'message' => 'Tunggu minimal 5 menit sebelum mengirim SOS baru.'
            ], 429);
        }

        // Buat SOS Alert
        $sos = SosAlert::create([
            'user_id' => $user->id_user,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'altitude' => $request->altitude,
            'gunung_id' => $request->gunung_id,
            'jalur_id' => $request->jalur_id,
            'message' => $request->message,
            'status' => 'pending',
            'battery_level' => $request->battery_level,
            'network_type' => $request->network_type,
            'is_offline_queued' => $request->is_offline_queued ?? false,
        ]);

        // Kirim Push Notification ke SAR
        $this->notifySAR($sos, $user);

        return response()->json([
            'success' => true,
            'message' => 'SOS Alert berhasil dikirim! Tim SAR akan segera merespon.',
            'data' => $sos->load(['gunung', 'jalur'])
        ], 201);
    }

    /**
     * Cek apakah user punya SOS aktif
     *
     * GET /api/sos/active
     */
    public function active()
    {
        $user = auth()->user();

        $activeSos = SosAlert::where('user_id', $user->id_user)
            ->active()
            ->latest()
            ->first();

        return response()->json([
            'success' => true,
            'has_active' => $activeSos !== null,
            'data' => $activeSos
        ]);
    }

    /**
     * Batalkan SOS (oleh user sendiri)
     *
     * PUT /api/sos/{id}/cancel
     */
    public function cancel($id)
    {
        $user = auth()->user();

        $sos = SosAlert::where('id', $id)
            ->where('user_id', $user->id_user)
            ->active()
            ->firstOrFail();

        $sos->update([
            'status' => 'false_alarm',
            'resolved_at' => now(),
            'handler_notes' => 'Dibatalkan oleh user'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'SOS berhasil dibatalkan.'
        ]);
    }

    /**
     * Get history SOS user
     *
     * GET /api/sos/history
     */
    public function history()
    {
        $user = auth()->user();

        $history = SosAlert::where('user_id', $user->id_user)
            ->with(['gunung', 'jalur'])
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    /**
     * Update FCM Token for push notifications
     *
     * POST /api/sos/token
     */
    public function updateToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $user = auth()->user();
        Log::info('FCM token sync requested', [
            'user_id' => $user?->id_user,
            'email' => $user?->email,
            'token_length' => strlen((string) $request->token),
        ]);

        $user->update([
            'fcm_token' => $request->token
        ]);

        Log::info('FCM token sync stored', [
            'user_id' => $user?->id_user,
            'has_fcm_token' => !empty($user?->fresh()?->fcm_token),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'FCM Token updated successfully'
        ]);
    }

    /**
     * Kirim push notification ke SAR
     */
    private function notifySAR(SosAlert $sos, User $user)
    {
        try {
            $credentialsPath = storage_path('firebase-adminsdk.json');
            
            if (!file_exists($credentialsPath)) {
                Log::warning("Firebase credentials not found, skipping SOS notification");
                return;
            }
            
            $factory = (new Factory)->withServiceAccount($credentialsPath);
            $messaging = $factory->createMessaging();

            // Build notification message
            $gunungName = $sos->gunung ? $sos->gunung->nama_gunung : 'Unknown';
            $title = "🆘 SOS DARURAT!";
            $body = "Dari: {$user->name}\n";
            $body .= "Lokasi: {$gunungName}\n";
            $body .= "Koordinat: {$sos->latitude}, {$sos->longitude}";
            
            if ($sos->message) {
                $body .= "\nPesan: {$sos->message}";
            }

            $notification = Notification::create($title, $body);

            // Determine topic - keep backward compatibility with existing mobile subscribers.
            $topics = ['sos_alerts_all'];
            if ($sos->gunung_id) {
                $topics[] = 'sar_gunung_' . $sos->gunung_id;
                $topics[] = 'gunung_' . $sos->gunung_id;
            }

            foreach ($topics as $topic) {
                $message = CloudMessage::withTarget('topic', $topic)
                    ->withNotification($notification)
                    ->withData([
                        'type' => 'sos_alert',
                        'sos_id' => (string) $sos->id,
                        'user_id' => (string) $user->id_user,
                        'user_name' => $user->name,
                        'latitude' => (string) $sos->latitude,
                        'longitude' => (string) $sos->longitude,
                        'gunung_id' => (string) $sos->gunung_id,
                        'click_action' => 'OPEN_SOS_DETAIL',
                    ]);

                $messaging->send($message);
            }
            
            Log::info("SOS notification sent for alert #{$sos->id}");
            
        } catch (\Exception $e) {
            Log::error("Failed to send SOS notification: " . $e->getMessage());
            // Don't throw - SOS is already saved, notification is secondary
        }
    }
}
