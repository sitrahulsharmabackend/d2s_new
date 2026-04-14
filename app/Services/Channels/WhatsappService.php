<?php

namespace App\Services\Channels;

use App\Models\Notification;
use App\Models\NotificationRecipient;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService implements ChannelInterface
{
    /**
     * Send WhatsApp message
     */
    public function send(
        NotificationRecipient $recipient,
        Notification $notification
    ): void {

        $receiver = $recipient->receiver;

        // 🔴 Phone number missing → skip
        if (empty($receiver->phone)) {
            throw new \Exception('WhatsApp phone number not found');
        }

        // Normalize phone (country code etc.)
        $phone = $this->formatPhone($receiver->phone);

        // Payload (generic – works for most providers)
        $payload = [
            'to'      => $phone,
            'type'    => 'text',
            'text'    => [
                'body' => $notification->message,
            ],
        ];

        // 🔹 Send via provider
        $response = $this->sendViaProvider($payload);

        // 🔴 Provider failure
        if (! $response['success']) {
            throw new \Exception($response['message']);
        }

        // Optional: store provider message id
        $recipient->update([
            'status' => 'sent'
        ]);
    }

    /**
     * Send message using selected provider
     */
    protected function sendViaProvider(array $payload): array
    {
        return [
                'success' => false,
                'message' => 'WhatsApp provider not configured'
        ];
        // $provider = config('services.whatsapp.provider');

        // return match ($provider) {

        //     'gupshup' => $this->sendViaGupshup($payload),

        //     'meta'    => $this->sendViaMeta($payload),

        //     default   => [
        //         'success' => false,
        //         'message' => 'WhatsApp provider not configured'
        //     ],
        // };
    }

    /**
     * Gupshup API
     */
    protected function sendViaGupshup(array $payload): array
    {
        // try {
        //     $response = Http::withHeaders([
        //         'apikey' => config('services.whatsapp.gupshup.api_key'),
        //         'Content-Type' => 'application/json',
        //     ])->post(
        //         config('services.whatsapp.gupshup.url'),
        //         [
        //             'channel' => 'whatsapp',
        //             'destination' => $payload['to'],
        //             'message' => json_encode([
        //                 'type' => 'text',
        //                 'text' => $payload['text']['body']
        //             ]),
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
        //     Log::error('Gupshup WhatsApp Error', ['error' => $e->getMessage()]);
        //     return ['success' => false, 'message' => $e->getMessage()];
        // }
    }

    /**
     * Meta (WhatsApp Cloud API)
     */
    protected function sendViaMeta(array $payload): array
    {
        // try {
        //     $response = Http::withToken(
        //         config('services.whatsapp.meta.token')
        //     )->post(
        //         config('services.whatsapp.meta.url'),
        //         [
        //             'messaging_product' => 'whatsapp',
        //             'to'   => $payload['to'],
        //             'type' => 'text',
        //             'text' => [
        //                 'body' => $payload['text']['body']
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
        //     Log::error('Meta WhatsApp Error', ['error' => $e->getMessage()]);
        //     return ['success' => false, 'message' => $e->getMessage()];
        // }
    }

    /**
     * Phone formatter (India default)
     */
    protected function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        // Add country code if missing
        if (strlen($phone) === 10) {
            $phone = '91' . $phone;
        }

        return $phone;
    }
}
