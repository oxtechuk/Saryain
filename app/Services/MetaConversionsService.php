<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetaConversionsService
{
    public function sendEvent(string $eventName, array $userData = [], array $customData = [], ?string $sourceUrl = null): bool
    {
        $pixelId = SiteSetting::getValue('meta_pixel_id');
        $accessToken = SiteSetting::getValue('meta_capi_token');

        if (empty($pixelId) || empty($accessToken)) {
            return false;
        }

        $testCode = SiteSetting::getValue('meta_test_event_code');

        $payload = [
            'data' => [
                [
                    'event_name' => $eventName,
                    'event_time' => time(),
                    'action_source' => 'website',
                    'event_source_url' => $sourceUrl ?: config('app.url'),
                    'user_data' => $this->formatUserData($userData),
                    'custom_data' => $customData,
                ],
            ],
        ];

        if (! empty($testCode)) {
            $payload['test_event_code'] = $testCode;
        }

        try {
            $response = Http::timeout(4)->post(
                "https://graph.facebook.com/v21.0/{$pixelId}/events?access_token={$accessToken}",
                $payload
            );

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('Meta CAPI dispatch failed: ' . $e->getMessage());
            return false;
        }
    }

    protected function formatUserData(array $userData): array
    {
        $formatted = [];

        if (! empty($userData['email'])) {
            $formatted['em'] = [hash('sha256', strtolower(trim($userData['email'])))];
        }
        if (! empty($userData['phone'])) {
            $digits = preg_replace('/\D+/', '', $userData['phone']);
            if ($digits) {
                $formatted['ph'] = [hash('sha256', $digits)];
            }
        }
        if (! empty($userData['ip'])) {
            $formatted['client_ip_address'] = $userData['ip'];
        }
        if (! empty($userData['user_agent'])) {
            $formatted['client_user_agent'] = $userData['user_agent'];
        }

        return $formatted;
    }
}
