<?php

namespace App\Services\Channels;

use App\Models\Notification;
use App\Models\NotificationRecipient;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Illuminate\Support\Facades\Log;

class AppPushService
{
    public function send(NotificationRecipient $recipient, Notification $notification)
    {

        Log::info('Push notification started', [
            'recipient_id' => $recipient->id ?? null,
            'notification_id' => $notification->id ?? null,
            'firebase_token' => $recipient->firebase_token ?? null
        ]);

        if (!$recipient->firebase_token) {

            Log::warning('Firebase token missing', [
                'recipient_id' => $recipient->id ?? null
            ]);

            return;
        }

        try {

            $messaging = Firebase::messaging();

            $message = CloudMessage::withTarget('token', $recipient->firebase_token)
                ->withNotification(
                    FirebaseNotification::create(
                        $notification->title,
                        strip_tags($notification->message)
                    )
                )
                ->withData([
                    'notification_id' => (string) $notification->id
                ]);

            Log::info('Sending push notification', [
                'token' => $recipient->firebase_token,
                'title' => $notification->title
            ]);

            $result = $messaging->send($message);

            Log::info('Push notification sent successfully', [
                'notification_id' => $notification->id,
                'recipient_id' => $recipient->id ?? null,
                'firebase_response' => $result
            ]);

        } catch (\Throwable $e) {

            Log::error('Push notification failed', [
                'notification_id' => $notification->id,
                'recipient_id' => $recipient->id ?? null,
                'error' => $e->getMessage()
            ]);
        }
    }
}