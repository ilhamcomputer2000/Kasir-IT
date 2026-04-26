<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppCloudApiService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.whatsapp_cloud.phone_number_id'))
            && !empty(config('services.whatsapp_cloud.access_token'));
    }

    public function normalizePhone(string $rawPhone): string
    {
        $normalized = preg_replace('/\D+/', '', $rawPhone) ?? '';
        if ($normalized === '') {
            return '';
        }

        if (str_starts_with($normalized, '0')) {
            return '62' . substr($normalized, 1);
        }

        if (!str_starts_with($normalized, '62')) {
            return '62' . $normalized;
        }

        return $normalized;
    }

    public function sendTextMessage(string $phone, string $message): array
    {
        $apiVersion = (string) config('services.whatsapp_cloud.api_version', 'v20.0');
        $phoneNumberId = (string) config('services.whatsapp_cloud.phone_number_id');
        $accessToken = (string) config('services.whatsapp_cloud.access_token');

        $endpoint = "https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages";

        $response = Http::withToken($accessToken)
            ->acceptJson()
            ->post($endpoint, [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $phone,
                'type' => 'text',
                'text' => [
                    'preview_url' => false,
                    'body' => $message,
                ],
            ]);

        if ($response->successful()) {
            return [
                'ok' => true,
                'message' => 'Invoice berhasil dikirim via WhatsApp API.',
                'response' => $response->json(),
            ];
        }

        return [
            'ok' => false,
            'message' => 'Gagal mengirim WhatsApp API: ' . $response->body(),
            'response' => $response->json(),
        ];
    }

    public function sendDocumentMessage(string $phone, string $documentUrl, string $filename, ?string $caption = null): array
    {
        $apiVersion = (string) config('services.whatsapp_cloud.api_version', 'v20.0');
        $phoneNumberId = (string) config('services.whatsapp_cloud.phone_number_id');
        $accessToken = (string) config('services.whatsapp_cloud.access_token');

        $endpoint = "https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $phone,
            'type' => 'document',
            'document' => [
                'link' => $documentUrl,
                'filename' => $filename,
            ],
        ];

        if (!empty($caption)) {
            $payload['document']['caption'] = $caption;
        }

        $response = Http::withToken($accessToken)
            ->acceptJson()
            ->post($endpoint, $payload);

        if ($response->successful()) {
            return [
                'ok' => true,
                'message' => 'Invoice PDF berhasil dikirim via WhatsApp API.',
                'response' => $response->json(),
            ];
        }

        return [
            'ok' => false,
            'message' => 'Gagal mengirim document WhatsApp API: ' . $response->body(),
            'response' => $response->json(),
        ];
    }

    public function uploadMedia(string $filename, string $binaryContent, string $mimeType = 'application/pdf'): array
    {
        $apiVersion = (string) config('services.whatsapp_cloud.api_version', 'v20.0');
        $phoneNumberId = (string) config('services.whatsapp_cloud.phone_number_id');
        $accessToken = (string) config('services.whatsapp_cloud.access_token');

        $endpoint = "https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/media";

        $response = Http::withToken($accessToken)
            ->acceptJson()
            ->attach('file', $binaryContent, $filename, ['Content-Type' => $mimeType])
            ->post($endpoint, [
                'messaging_product' => 'whatsapp',
                'type' => $mimeType,
            ]);

        if ($response->successful() && !empty($response->json('id'))) {
            return [
                'ok' => true,
                'media_id' => (string) $response->json('id'),
                'response' => $response->json(),
            ];
        }

        return [
            'ok' => false,
            'message' => 'Gagal upload media WhatsApp API: ' . $response->body(),
            'response' => $response->json(),
        ];
    }

    public function sendDocumentByMediaId(string $phone, string $mediaId, string $filename, ?string $caption = null): array
    {
        $apiVersion = (string) config('services.whatsapp_cloud.api_version', 'v20.0');
        $phoneNumberId = (string) config('services.whatsapp_cloud.phone_number_id');
        $accessToken = (string) config('services.whatsapp_cloud.access_token');

        $endpoint = "https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $phone,
            'type' => 'document',
            'document' => [
                'id' => $mediaId,
                'filename' => $filename,
            ],
        ];

        if (!empty($caption)) {
            $payload['document']['caption'] = $caption;
        }

        $response = Http::withToken($accessToken)
            ->acceptJson()
            ->post($endpoint, $payload);

        if ($response->successful()) {
            return [
                'ok' => true,
                'message' => 'Invoice PDF berhasil dikirim via WhatsApp API.',
                'response' => $response->json(),
            ];
        }

        return [
            'ok' => false,
            'message' => 'Gagal kirim document by media id: ' . $response->body(),
            'response' => $response->json(),
        ];
    }
}
