<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

/**
 * Auto-Alert Dispatch Service
 * Automatically sends alerts to hikers based on risk analysis
 */
class AlertDispatcher
{
    private $messaging;

    public function __construct()
    {
        $credentialsPath = storage_path('firebase-adminsdk.json');
        if (file_exists($credentialsPath)) {
            $factory = (new Factory)->withServiceAccount($credentialsPath);
            $this->messaging = $factory->createMessaging();
        }
    }

    private function isMessagingReady(): bool
    {
        if (!$this->messaging) {
            Log::warning('FCM messaging is not initialized. Check firebase-adminsdk.json.');
            return false;
        }
        return true;
    }

    /**
     * Dispatch alert based on risk type
     */
    public function dispatchRiskAlert($userId, $risk)
    {
        if (!$this->isMessagingReady()) {
            return false;
        }

        $user = User::find($userId);
        if (!$user || !$user->fcm_token) {
            Log::warning("Cannot send alert: User {$userId} has no FCM token");
            return false;
        }

        $alertMessage = $this->getAlertMessage($risk);
        
        try {
            $notification = Notification::create(
                $alertMessage['title'],
                $alertMessage['body']
            );

            $message = CloudMessage::withTarget('token', $user->fcm_token)
                ->withNotification($notification)
                ->withData([
                    'type' => 'risk_alert',
                    'risk_type' => $risk['type'],
                    'risk_level' => $risk['level'],
                    'priority' => $risk['priority'] ?? 3,
                    'timestamp' => now()->toIso8601String()
                ]);

            $this->messaging->send($message);

            Log::info("🚨 Risk Alert Sent", [
                'user_id' => $userId,
                'user_name' => $user->name,
                'risk_type' => $risk['type'],
                'level' => $risk['level']
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to send risk alert", [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get alert message based on risk type
     */
    private function getAlertMessage($risk)
    {
        return match($risk['type']) {
            'fatigue' => [
                'title' => '⚠️ Rest Alert',
                'body' => 'You have been stationary for a while. Are you okay? Please respond or take a rest if needed.'
            ],
            'altitude_sickness' => [
                'title' => '🏔️ Altitude Warning',
                'body' => 'You are ascending too quickly. Slow down and acclimatize to prevent altitude sickness.'
            ],
            'off_trail' => [
                'title' => '🧭 Off-Trail Alert',
                'body' => 'You appear to be off the official trail. Please return to the marked path for your safety.'
            ],
            'nightfall' => [
                'title' => '🌙 Nightfall Warning',
                'body' => 'It will be dark soon. Please speed up to reach the next checkpoint or prepare to camp safely.'
            ],
            'low_battery' => [
                'title' => '🔋 Low Battery Alert',
                'body' => 'Your phone battery is low. Please conserve power and inform your group.'
            ],
            default => [
                'title' => '⚠️ Safety Alert',
                'body' => $risk['message'] ?? 'Please check your safety status.'
            ]
        };
    }

    /**
     * Broadcast alert to all hikers in a specific area
     */
    public function broadcastAreaAlert($gunungId, $title, $message)
    {
        if (!$this->isMessagingReady()) {
            return 0;
        }

        $users = User::where('gunung_id', $gunungId)
            ->whereNotNull('fcm_token')
            ->get();

        $sentCount = 0;
        foreach ($users as $user) {
            try {
                $notification = Notification::create($title, $message);
                $fcmMessage = CloudMessage::withTarget('token', $user->fcm_token)
                    ->withNotification($notification)
                    ->withData([
                        'type' => 'broadcast_alert',
                        'gunung_id' => (string)$gunungId
                    ]);

                $this->messaging->send($fcmMessage);
                $sentCount++;
            } catch (\Exception $e) {
                Log::error("Broadcast failed for user {$user->id_user}: " . $e->getMessage());
            }
        }

        Log::info("📢 Broadcast Alert Sent", [
            'gunung_id' => $gunungId,
            'recipients' => $sentCount
        ]);

        return $sentCount;
    }

    /**
     * Send emergency escalation to SAR team
     */
    public function escalateToSAR($userId, $reason)
    {
        if (!$this->isMessagingReady()) {
            return false;
        }

        $user = User::find($userId);
        if (!$user) return false;

        // Find SAR officers for this mountain
        $sarOfficers = User::whereIn('role', ['sar', 'officer'])
            ->where('gunung_id', $user->gunung_id ?? null)
            ->whereNotNull('fcm_token')
            ->get();

        foreach ($sarOfficers as $officer) {
            try {
                $notification = Notification::create(
                    '🚨 EMERGENCY ESCALATION',
                    "Hiker {$user->name} requires immediate attention. Reason: {$reason}"
                );

                $message = CloudMessage::withTarget('token', $officer->fcm_token)
                    ->withNotification($notification)
                    ->withData([
                        'type' => 'sar_escalation',
                        'user_id' => (string)$userId,
                        'hiker_name' => $user->name,
                        'reason' => $reason,
                        'priority' => '1'
                    ]);

                $this->messaging->send($message);

            } catch (\Exception $e) {
                Log::error("SAR escalation failed: " . $e->getMessage());
            }
        }

        Log::critical("🆘 SAR ESCALATION", [
            'hiker_id' => $userId,
            'hiker_name' => $user->name,
            'reason' => $reason
        ]);

        return true;
    }

    /**
     * Notify officers that a NEW BOOKING/manifest was submitted (not started yet).
     * Different from check-in — hiker hasn't left yet, just registered.
     */
    public function notifyOfficerOfNewBooking($userId, $gunungId, $bookingCode)
    {
        if (!$this->isMessagingReady()) {
            return false;
        }

        $user = User::find($userId);
        if (!$user) return false;

        $officers = User::whereIn('role', ['sar', 'officer'])
            ->where('gunung_id', $gunungId)
            ->whereNotNull('fcm_token')
            ->get();

        foreach ($officers as $officer) {
            try {
                $notification = Notification::create(
                    '📋 BOOKING MANIFEST BARU',
                    "{$user->name} mendaftar pendakian. Kode: {$bookingCode}. Verifikasi di pos keberangkatan."
                );

                $fcmMessage = CloudMessage::withTarget('token', $officer->fcm_token)
                    ->withNotification($notification)
                    ->withData([
                        'type'         => 'new_booking',
                        'user_id'      => (string) $userId,
                        'hiker_name'   => $user->name,
                        'gunung_id'    => (string) $gunungId,
                        'booking_code' => $bookingCode,
                    ]);

                $this->messaging->send($fcmMessage);
            } catch (\Exception $e) {
                Log::error("New booking notification failed for officer {$officer->id_user}: " . $e->getMessage());
            }
        }

        return true;
    }

    /**
     * Notify officers that a hiker has checked in (started hiking).
     * Called by officer dashboard when verifying at the physical POS.
     */
    public function notifyOfficerOfCheckIn($userId, $gunungId)
    {
        if (!$this->isMessagingReady()) {
            return false;
        }

        $user = User::find($userId);
        if (!$user) return false;

        $officers = User::whereIn('role', ['sar', 'officer'])
            ->where('gunung_id', $gunungId)
            ->whereNotNull('fcm_token')
            ->get();

        foreach ($officers as $officer) {
            try {
                $notification = Notification::create(
                    '📍 PENDAKI MULAI (CHECK-IN)',
                    "Hiker {$user->name} baru saja memulai pendakian. Cek manifes di dashboard."
                );

                $message = CloudMessage::withTarget('token', $officer->fcm_token)
                    ->withNotification($notification)
                    ->withData([
                        'type' => 'hiker_checkin',
                        'user_id' => (string)$userId,
                        'hiker_name' => $user->name,
                        'gunung_id' => (string)$gunungId
                    ]);

                $this->messaging->send($message);

            } catch (\Exception $e) {
                Log::error("Check-in notification failed for officer {$officer->id_user}: " . $e->getMessage());
            }
        }

        return true;
    }
}
