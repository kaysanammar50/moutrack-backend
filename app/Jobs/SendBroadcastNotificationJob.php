<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class SendBroadcastNotificationJob
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [30, 120, 300];

    public function __construct(
        private readonly string $topic,
        private readonly string $title,
        private readonly string $body,
        private readonly string $type,
        private readonly string $target
    ) {
        $this->onQueue('notifications');
    }

    public function handle(): void
    {
        $credentialsPath = storage_path('firebase-adminsdk.json');
        if (!file_exists($credentialsPath)) {
            Log::error('Broadcast push skipped: firebase-adminsdk.json not found');
            return;
        }

        try {
            $factory = (new Factory)->withServiceAccount($credentialsPath);
            $messaging = $factory->createMessaging();

            $notification = Notification::create($this->title, $this->body);

            $message = CloudMessage::withTarget('topic', $this->topic)
                ->withNotification($notification)
                ->withData([
                    'type' => $this->type,
                    'target' => $this->target,
                    'judul' => $this->title,
                    'message' => $this->body,
                    'click_action' => 'OPEN_BROADCAST_SCREEN',
                ]);

            $messaging->send($message);

            Log::info('Broadcast push sent', [
                'topic' => $this->topic,
                'type' => $this->type,
            ]);
        } catch (\Throwable $e) {
            Log::error('Broadcast push failed', [
                'topic' => $this->topic,
                'type' => $this->type,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Broadcast push job failed', [
            'topic' => $this->topic,
            'type' => $this->type,
            'error' => $exception->getMessage(),
        ]);
    }
}
