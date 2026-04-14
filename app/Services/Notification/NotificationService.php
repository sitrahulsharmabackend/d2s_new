<?php

namespace App\Services\Notification;

use App\Enums\RecipientType;
use App\Enums\SendMode;
use App\Enums\SendTiming;
use App\Enums\SendVia;
use App\Jobs\SendNotificationJob;
use App\Models\{User, StudentEnvelope};
use App\Models\Notification;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function send(array $data): Notification
    {
        return DB::transaction(function () use ($data) {
            /** ---------------- Save Notification ---------------- */
            $notification = Notification::create([
                'school_id' => $data['school_id'] ?? session('school_id'),
                'session_id' => $data['session_id'] ?? session('session_id'),
                'title' => $data['title'],
                'message' => $data['message'],
                'template_id' => $data['message_by'] == 'TEMPLATE' ? $data['template_id'] : NULL,
                'send_via' => $data['send_via'],
                'recipient_type' => $data['recipient_type'],
                'mode' => $data['mode'],
                'filters' => $data['filters'],
                'schedule_at' => $data['schedule_at'] ?? null,
            ]);
            Log::info('Notification created', [
                'notification_id' => $notification->id,
                'school_id' => $data['session_id'] ?? session('session_id'),
            ]);

            /** ---------------- Resolve Recipients ---------------- */
            $recipients = app(RecipientResolverService::class)->resolve(
                RecipientType::from($data['recipient_type']),
                $data
            );

            Log::info('Recipients resolved', [
                'type' => $data['recipient_type'],
                'count' => $recipients->count(),
            ]);
            /** ---------------- Save Recipients ---------------- */
            foreach ($recipients as $recipient) {
                Log::debug('Saving recipient', [
                    'receiver_id' => $recipient->id,
                    'receiver_type' => $recipient instanceof StudentEnvelope ? 'Student' : 'User',
                ]);
                $notification->recipients()->create([
                    'receiver_id' => $recipient->id,
                    'receiver_type' => $recipient?->recipent_type == 'STUDENT'
                        ? StudentEnvelope::class
                        : User::class,
                    'send_via' => $data['send_via'],
                    'firebase_token' => $recipient->firebase_token ?? null,
                    'status' => 'pending',
                ]);
            }

            /** ---------------- TEST MODE (no dispatch) ---------------- */
            if ($data['mode'] === SendMode::TEST->value) {
                return $notification;
            }

            /** ---------------- Dispatch Job ---------------- */
            if ($data['timing'] === SendTiming::NOW->value) {
                Log::info('Dispatching notification job immediately', [
                    'notification_id' => $notification->id,
                ]);
                SendNotificationJob::dispatch($notification);
            } else {
                Log::info('Dispatching scheduled notification job', [
                    'notification_id' => $notification->id,
                    'schedule_at' => $data['schedule_at'],
                ]);
                SendNotificationJob::dispatch($notification)
                    ->delay(Carbon::parse($data['schedule_at']));
            }

            return $notification;
        });
    }
}
