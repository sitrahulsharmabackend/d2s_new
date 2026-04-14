<?php

namespace App\Jobs;

use App\Enums\SendVia;
use App\Models\Notification;
use App\Models\NotificationRecipient;
use App\Services\Channels\AppPushService;
use App\Services\Channels\SmsService;
use App\Services\Channels\WhatsappService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, Queueable, InteractsWithQueue, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    public function __construct(public Notification $notification) {}

    public function handle(
        AppPushService $appPush,
        SmsService $sms,
        WhatsappService $whatsapp
    ): void {

        $this->notification->markQueued();

        foreach ($this->notification->recipients as $recipient) {
            try {

                $channels = $this->channels($recipient->send_via);

                foreach ($channels as $channel) {
                    match ($channel) {
                        SendVia::APP->value =>
                            $appPush->send($recipient, $this->notification),

                        SendVia::SMS->value =>
                            $sms->send($recipient, $this->notification),

                        SendVia::WHATSAPP->value =>
                            $whatsapp->send($recipient, $this->notification),
                    };
                }

                $recipient->markAsSent();

            } catch (\Throwable $e) {
                $recipient->markAsFailed();
                report($e);
            }
        }

        $this->notification->markSent();
    }

    private function channels(string $sendVia): array
    {
        return match ($sendVia) {
            'NOTIFICATION_FOR_APP' => ['APP'],
            SendVia::ALL->value      => ['APP','SMS','WHATSAPP'],
            SendVia::APP_SMS->value  => ['APP','SMS'],
            SendVia::APP_WA->value   => ['APP','WHATSAPP'],
            default                  => [$sendVia],
        };
    }
}
