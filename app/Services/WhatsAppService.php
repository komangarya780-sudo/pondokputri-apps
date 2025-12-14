<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function sendMessage(string $to, string $message): bool
    {
        $phoneNumberId = config('services.whatsapp.phone_number_id');
        $accessToken = config('services.whatsapp.access_token');

        if (!$phoneNumberId || !$accessToken) {
            Log::warning('WhatsApp config missing', compact('phoneNumberId', 'accessToken'));
            return false;
        }

        $normalized = $this->normalizePhone($to);

        try {
            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->post("https://graph.facebook.com/v17.0/{$phoneNumberId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $normalized,
                    'type' => 'text',
                    'text' => [
                        'body' => $message,
                    ],
                ]);

            if (!$response->successful()) {
                Log::error('WhatsApp API error', [
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('WhatsApp API exception', ['error' => $e->getMessage()]);
            return false;
        }
    }

    private function normalizePhone(string $raw): string
    {
        // Remove non-digits
        $digits = preg_replace('/\D+/', '', $raw);
        if (!$digits) return $raw;

        // If starts with 0 -> replace with 62 (Indonesia)
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }
}

