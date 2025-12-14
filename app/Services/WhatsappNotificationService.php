<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappNotificationService
{
    public function sendMessage(string $to, string $message): bool
    {
        $token = config('services.fonnte.token');
        $endpoint = config('services.fonnte.endpoint', 'https://api.fonnte.com/send');

        if (!$token) {
            Log::warning('Fonnte token missing');
            return false;
        }

        $normalized = $this->normalizePhone($to);

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($endpoint, [
                'target' => $normalized,
                'message' => $message,
            ]);

            if (!$response->successful()) {
                Log::error('Fonnte API error', [
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);
                return false;
            }

            Log::info('Fonnte message sent', [
                'to' => $normalized,
            ]);
            return true;
        } catch (\Throwable $e) {
            Log::error('Fonnte API exception', ['error' => $e->getMessage()]);
            return false;
        }
    }

    private function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw);
        if (!$digits) return $raw;
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        return $digits;
    }
}

