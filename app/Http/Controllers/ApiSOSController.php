<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SosAlert;
use App\Models\User;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * ============================================
 * API SOS CONTROLLER
 * ============================================
 */
class ApiSOSController extends Controller
{
    /**
     * Kirim SOS Alert baru — TOCTOU-safe via single DB transaction.
     * POST /api/sos
     */
    public function store(Request $request)
    {
        $request->validate([
            'latitude'         => 'required|numeric',
            'longitude'        => 'required|numeric',
            'is_offline_queued'=> 'sometimes|boolean',
            'queued_at'        => 'nullable|date',
            'audio_note'       => 'nullable|file|mimes:webm,mp3,wav,m4a,3gp|max:2048',
        ]);

        $user = auth()->user();

        // ── Priority score ──────────────────────────────────────────
        $incidentType  = $request->input('incident_type', 'MANUAL');
        $priorityScore = $incidentType === 'FALL_DETECTION' ? 50 : 10;
        if ($request->hasFile('audio_note'))                    $priorityScore += 20;
        if ($request->battery_level && $request->battery_level < 20) $priorityScore += 15;
        if ($request->altitude      && $request->altitude      > 2500) $priorityScore += 10;

        // ── Store audio file BEFORE entering the transaction ────────
        $audioPath = null;
        if ($request->hasFile('audio_note')) {
            $audioPath = $request->file('audio_note')->store('sos_audio', 'public');
        }

        // ── TOCTOU-safe: check + insert inside ONE transaction ──────
        $sos           = null;
        $alreadyActive = false;
        $cooldownBlock = false;

        DB::transaction(function () use (
            $request, $user, $priorityScore, $incidentType, $audioPath,
            &$sos, &$alreadyActive, &$cooldownBlock
        ) {
            // 1. Lock existing active rows for this user to prevent duplicate SOS
            $existingActive = SosAlert::where('user_id', $user->id_user)
                ->active()
                ->lockForUpdate()
                ->exists();

            if ($existingActive) {
                $alreadyActive = true;
                return;
            }

            // 2. Cooldown: skip for offline-queued retries, but validate queued_at
            if (!$request->boolean('is_offline_queued')) {
                $recent = SosAlert::where('user_id', $user->id_user)
                    ->where('created_at', '>=', now()->subMinutes(5))
                    ->lockForUpdate()
                    ->exists();

                if ($recent) {
                    $cooldownBlock = true;
                    return;
                }
            } else {
                // 🛡️ FIX: Verifikasi queued_at masuk akal — cegah bypass cooldown
                // dengan kirim is_offline_queued=true sembarangan
                $queuedAt = $request->input('queued_at');
                if ($queuedAt) {
                    try {
                        $queuedTime = \Carbon\Carbon::parse($queuedAt);
                        if ($queuedTime->isFuture() || $queuedTime->diffInHours(now()) > 24) {
                            $cooldownBlock = true;
                            return;
                        }
                    } catch (\Exception $e) {
                        $cooldownBlock = true;
                        return;
                    }
                }
            }

            // 3. Create inside the same transaction — safe from race conditions
            $sos = SosAlert::create([
                'user_id'           => $user->id_user,
                'latitude'          => $request->latitude,
                'longitude'         => $request->longitude,
                'altitude'          => $request->altitude,
                'gunung_id'         => $request->gunung_id,
                'jalur_id'          => $request->jalur_id,
                'message'           => $request->message,
                'status'            => 'pending',
                'battery_level'     => $request->battery_level,
                'network_type'      => $request->network_type,
                'is_offline_queued' => $request->is_offline_queued ?? false,
                'audio_note'        => $audioPath,
                'priority_score'    => $priorityScore,
                'incident_type'     => $incidentType,
            ]);
        });

        if ($alreadyActive) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki SOS aktif. Batalkan dulu sebelum mengirim yang baru.',
            ], 429);
        }

        if ($cooldownBlock) {
            return response()->json([
                'success' => false,
                'message' => 'Tunggu minimal 5 menit sebelum mengirim SOS baru.',
            ], 429);
        }

        if (!$sos) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat SOS. Coba lagi.',
            ], 500);
        }

        // ── Push notification (outside transaction — run after HTTP response) ───
        dispatch(function () use ($sos, $user) {
            $this->notifyOfficers($sos, $user);
        })->afterResponse();

        $sos->load(['gunung', 'jalur']);
        $displayName = $user->name ?? $user->username ?? ('Pendaki #' . $user->id_user);

        return response()->json([
            'success' => true,
            'message' => 'SOS Alert berhasil dikirim! Petugas akan segera merespon.',
            'data'    => array_merge($sos->toArray(), [
                'user_name'  => $displayName,
                'user_phone' => $user->phone_number,
            ]),
        ], 201);
    }

    /**
     * Cek SOS aktif user — returns only safe fields to client.
     * GET /api/sos/active
     */
    public function active()
    {
        $user = auth()->user();

        $activeSos = SosAlert::where('user_id', $user->id_user)
            ->active()
            ->latest()
            ->first();

        $safeData = $activeSos ? [
            'id'         => $activeSos->id,
            'latitude'   => $activeSos->latitude,
            'longitude'  => $activeSos->longitude,
            'status'     => $activeSos->status,
            'message'    => $activeSos->message,
            'gunung_id'  => $activeSos->gunung_id,
            'jalur_id'   => $activeSos->jalur_id,
            'created_at' => $activeSos->created_at,
        ] : null;

        return response()->json([
            'success'    => true,
            'has_active' => $activeSos !== null,
            'data'       => $safeData,
        ]);
    }

    /**
     * Batalkan SOS (oleh user sendiri)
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
            'status'        => 'false_alarm',
            'resolved_at'   => now(),
            'handler_notes' => 'Dibatalkan oleh user',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'SOS berhasil dibatalkan.',
        ]);
    }

    /**
     * Riwayat SOS user
     * GET /api/sos/history
     */
    public function history()
    {
        $user = auth()->user();

        $history = SosAlert::where('user_id', $user->id_user)
            ->with(['gunung:id,nama_gunung', 'jalur:id,nama_jalur'])
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($s) => [
                'id'         => $s->id,
                'status'     => $s->status,
                'latitude'   => $s->latitude,
                'longitude'  => $s->longitude,
                'message'    => $s->message,
                'gunung'     => $s->gunung ? ['id' => $s->gunung->id, 'nama' => $s->gunung->nama_gunung] : null,
                'jalur'      => $s->jalur  ? ['id' => $s->jalur->id,  'nama' => $s->jalur->nama_jalur]  : null,
                'created_at' => $s->created_at,
                'resolved_at'=> $s->resolved_at,
            ]);

        return response()->json([
            'success' => true,
            'data'    => $history,
        ]);
    }

    /**
     * Update FCM Token
     * POST /api/sos/token
     */
    public function updateToken(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        $user = auth()->user();
        $user->update(['fcm_token' => $request->token]);

        Log::info('FCM token synced', ['user_id' => $user->id_user]);

        return response()->json(['success' => true, 'message' => 'FCM Token updated successfully']);
    }

    /**
     * Kirim push notification ke Officer/SAR
     */
    private function notifyOfficers(SosAlert $sos, User $user): void
    {
        try {
            $credentialsPath = storage_path('firebase-adminsdk.json');
            if (!file_exists($credentialsPath)) {
                Log::warning('Firebase credentials not found, skipping SOS notification');
                return;
            }

            $messaging   = (new Factory)->withServiceAccount($credentialsPath)->createMessaging();
            $gunungName  = $sos->gunung?->nama_gunung ?? 'Unknown';
            $caller      = $user->name ?? $user->username ?? ('User #' . $user->id_user);
            $body        = "Dari: {$caller}\nLokasi: {$gunungName}\nKoordinat: {$sos->latitude}, {$sos->longitude}";
            if ($sos->message) $body .= "\nPesan: {$sos->message}";

            $notification = Notification::create('🆘 SOS DARURAT!', $body);

            $topics = ['sos_alerts_all'];
            if ($sos->gunung_id) {
                $topics[] = 'sar_gunung_' . $sos->gunung_id;
                $topics[] = 'gunung_'     . $sos->gunung_id;
            }

            $data = [
                'type'         => 'sos_alert',
                'sos_id'       => (string) $sos->id,
                'user_id'      => (string) $user->id_user,
                'user_name'    => $caller,
                'latitude'     => (string) $sos->latitude,
                'longitude'    => (string) $sos->longitude,
                'gunung_id'    => (string) $sos->gunung_id,
                'click_action' => 'OPEN_TACTICAL_MAP', // Updated to match Android handleDataPayload
            ];

            // 🛡️ ENHANCED SOS NOTIFICATION (Critical Priority)
            $androidConfig = [
                'priority' => 'high',
                'notification' => [
                    'sound' => 'default',
                    'channel_id' => 'mountrack_emergency', // Dedicated loud channel
                    'priority' => 'max',
                    'visibility' => 'public',
                ]
            ];

            $apnsConfig = [
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => '🆘 SOS DARURAT!',
                            'body' => $body,
                        ],
                        'sound' => 'default',
                        'critical-alert' => 1, // Bypasses Silent/DND on iOS
                    ],
                ],
            ];

            foreach ($topics as $topic) {
                $messaging->send(
                    CloudMessage::withTarget('topic', $topic)
                        ->withNotification($notification)
                        ->withData($data)
                        ->withAndroidConfig($androidConfig)
                        ->withApnsConfig($apnsConfig)
                );
            }

            Log::info("SOS notification sent for alert #{$sos->id}");
        } catch (\Exception $e) {
            // Don't throw — SOS is already saved; notification is a secondary concern
            Log::error('Failed to send SOS notification: ' . $e->getMessage());
        }
    }
}
