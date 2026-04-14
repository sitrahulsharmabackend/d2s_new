<?php

namespace App\Services\Channels;

use App\Models\Notification;
use App\Models\NotificationRecipient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService implements ChannelInterface
{
    /**
     * Send SMS
     */
    public function send(
        NotificationRecipient $recipient,
        Notification $notification
    ): void {

        $receiver = $recipient->receiver;

        // 🔴 Phone missing
        if (empty($receiver->phone)) {
            throw new \Exception('SMS phone number not found');
        }

        $phone = $this->formatPhone($receiver->phone);

        // SMS text (160 char safe optional)
        $message = $this->normalizeMessage($notification->message);

        // Provider payload
        $payload = [
            'to'      => $phone,
            'message' => $message,
        ];

        // Send
        $response = $this->sendViaProvider($payload);

        if (! $response['success']) {
            throw new \Exception($response['message']);
        }

        // Optional status update
        $recipient->update([
            'status' => 'sent'
        ]);
    }

    /**
     * Choose provider
     */
    protected function sendViaProvider(array $payload): array
    {
         return [
                'success' => false,
                'message' => 'SMS provider not configured'
         ];
        // $provider = config('services.sms.provider');

        // return match ($provider) {

        //     'msg91'   => $this->sendViaMsg91($payload),

        //     'twilio'  => $this->sendViaTwilio($payload),

        //     default   => [
        //         'success' => false,
        //         'message' => 'SMS provider not configured'
        //     ],
        // };
    }

    /**
     * MSG91 API
     */
    protected function sendViaMsg91(array $payload): array
    {
        // try {
        //     $response = Http::withHeaders([
        //         'authkey' => config('services.sms.msg91.auth_key'),
        //         'Content-Type' => 'application/json',
        //     ])->post(
        //         config('services.sms.msg91.url'),
        //         [
        //             'sender'   => config('services.sms.msg91.sender'),
        //             'route'    => '4',
        //             'country'  => '91',
        //             'sms' => [
        //                 [
        //                     'message' => $payload['message'],
        //                     'to'      => [$payload['to']]
        //                 ]
        //             ]
        //         ]
        //     );

        //     if ($response->failed()) {
        //         return [
        //             'success' => false,
        //             'message' => $response->body()
        //         ];
        //     }

        //     return ['success' => true];

        // } catch (\Throwable $e) {
        //     Log::error('MSG91 SMS Error', ['error' => $e->getMessage()]);
        //     return ['success' => false, 'message' => $e->getMessage()];
        // }
    }

    /**
     * Twilio API
     */
    protected function sendViaTwilio(array $payload): array
    {
        // try {
        //     $response = Http::withBasicAuth(
        //         config('services.sms.twilio.sid'),
        //         config('services.sms.twilio.token')
        //     )->post(
        //         config('services.sms.twilio.url'),
        //         [
        //             'From' => config('services.sms.twilio.from'),
        //             'To'   => '+' . $payload['to'],
        //             'Body' => $payload['message'],
        //         ]
        //     );

        //     if ($response->failed()) {
        //         return [
        //             'success' => false,
        //             'message' => $response->body()
        //         ];
        //     }

        //     return ['success' => true];

        // } catch (\Throwable $e) {
        //     Log::error('Twilio SMS Error', ['error' => $e->getMessage()]);
        //     return ['success' => false, 'message' => $e->getMessage()];
        // }
    }

    /**
     * Normalize SMS text
     */
    protected function normalizeMessage(string $message): string
    {
        return trim(strip_tags($message));
    }

    /**
     * Phone formatter (India default)
     */
    protected function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (strlen($phone) === 10) {
            $phone = '91' . $phone;
        }

        return $phone;
    }
}
