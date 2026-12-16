<?php

namespace App\Services;

use App\Models\DeviceGuru;
use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription as WebPushSubscription;
use Minishlink\WebPush\WebPush;

class PushNotificationService
{
    public static function sendToUser($target, $title, $body, $actionUrl = null): bool
    {
        try {
            if (is_array($target) || is_object($target)) {
                $subscription = (array) $target;

                if (isset($subscription['endpoint'])) {
                    return self::sendWebPush(
                        $subscription,
                        (string) $title,
                        (string) $body,
                        $actionUrl
                    );
                }
            }

            if (is_string($target) && $target !== '') {
                return self::sendFcm(
                    $target,
                    (string) $title,
                    (string) $body,
                    $actionUrl
                );
            }

            return false;
        } catch (\Throwable $exception) {
            Log::error('PushNotificationService sendToUser error', [
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Prioritas FCM HTTP v1. Jika gagal, coba Web Push subscription.
     */
    public static function sendToDevice(
        DeviceGuru $device,
        string $title,
        string $body,
        ?string $actionUrl = null
    ): bool {
        if (!empty($device->fcm_token)) {
            if (self::sendFcm($device->fcm_token, $title, $body, $actionUrl)) {
                return true;
            }

            Log::warning('FCM gagal; mencoba Web Push fallback.', [
                'device_id' => $device->device_id,
            ]);
        }

        if (!empty($device->push_subscription)) {
            return self::sendWebPush(
                $device->push_subscription,
                $title,
                $body,
                $actionUrl
            );
        }

        Log::warning('Perangkat tidak memiliki token atau subscription push.', [
            'device_id' => $device->device_id,
        ]);

        return false;
    }

    protected static function getFcmAccessToken(): ?string
    {
        $cachedToken = Cache::get('fcm_v1_access_token');

        if ($cachedToken) {
            return $cachedToken;
        }

        $credentialsPath = config('services.firebase.credentials');

        if (!$credentialsPath || !is_file($credentialsPath)) {
            Log::error('FCM service-account JSON tidak ditemukan.', [
                'configured_path' => $credentialsPath ?: null,
            ]);

            return null;
        }

        try {
            $client = new GoogleClient();
            $client->setAuthConfig($credentialsPath);
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

            $tokenResponse = $client->fetchAccessTokenWithAssertion();

            if (
                isset($tokenResponse['error']) ||
                empty($tokenResponse['access_token'])
            ) {
                Log::error('FCM OAuth2 gagal memperoleh access token.', [
                    'error' => $tokenResponse['error'] ?? 'unknown',
                    'error_description' => $tokenResponse['error_description'] ?? null,
                ]);

                return null;
            }

            Cache::put(
                'fcm_v1_access_token',
                $tokenResponse['access_token'],
                now()->addMinutes(50)
            );

            return $tokenResponse['access_token'];
        } catch (\Throwable $exception) {
            Log::error('FCM OAuth2 exception.', [
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    protected static function sendFcm(
        string $fcmToken,
        string $title,
        string $body,
        ?string $actionUrl = null
    ): bool {
        $projectId = config('services.firebase.project_id');

        if (!$projectId) {
            Log::error('services.firebase.project_id kosong.');
            return false;
        }

        $accessToken = self::getFcmAccessToken();

        if (!$accessToken) {
            return false;
        }

        $link = $actionUrl ?: url('/guru/dashboard');

        // FCM webpush.fcm_options.link harus berupa URL HTTPS.
        $webpushConfig = [
            'notification' => [
                'icon' => asset('icons/icon-192x192.png'),
            ],
        ];

        if (str_starts_with($link, 'https://')) {
            $webpushConfig['fcm_options'] = ['link' => $link];
        }

        $payload = [
            'message' => [
                'token' => $fcmToken,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'webpush' => $webpushConfig,
                'data' => [
                    'url' => (string) $link,
                    'title' => (string) $title,
                    'body' => (string) $body,
                ],
            ],
        ];

        try {
            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->asJson()
                ->timeout(20)
                ->post(
                    "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send",
                    $payload
                );

            if ($response->successful()) {
                Log::info('FCM notification berhasil dikirim.', [
                    'project_id' => $projectId,
                    'http_status' => $response->status(),
                ]);

                return true;
            }

            if ($response->status() === 401) {
                Cache::forget('fcm_v1_access_token');
            }

            $responseBody = $response->json();
            $errorStatus = data_get($responseBody, 'error.status');
            $errorMessage = data_get($responseBody, 'error.message', '');

            // Hanya hapus token jika FCM secara eksplisit menyatakan UNREGISTERED.
            if ($errorStatus === 'UNREGISTERED') {
                DeviceGuru::where('fcm_token', $fcmToken)
                    ->update(['fcm_token' => null]);

                Log::warning('FCM token UNREGISTERED; token dibersihkan dari database.');
            }

            Log::error('FCM HTTP v1 mengembalikan error.', [
                'http_status' => $response->status(),
                'error_status' => $errorStatus,
                'error_message' => $errorMessage,
            ]);

            return false;
        } catch (\Throwable $exception) {
            Log::error('FCM HTTP v1 exception.', [
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    protected static function sendWebPush(
        $subscription,
        string $title,
        string $body,
        ?string $actionUrl = null
    ): bool {
        $vapidPublic = config('services.webpush.public_key');
        $vapidPrivate = config('services.webpush.private_key');
        $vapidSubject = config('services.webpush.subject');

        if (!$vapidPublic || !$vapidPrivate || !$vapidSubject) {
            Log::error('Konfigurasi VAPID belum lengkap.');
            return false;
        }

        try {
            if (is_string($subscription)) {
                $subscription = json_decode($subscription, true);
            } elseif (is_object($subscription)) {
                $subscription = (array) $subscription;
            }

            if (!is_array($subscription) || empty($subscription['endpoint'])) {
                Log::warning('Web Push subscription tidak memiliki endpoint.');
                return false;
            }

            $keys = $subscription['keys'] ?? [];
            $p256dh = $keys['p256dh'] ?? ($subscription['p256dh'] ?? null);
            $authKey = $keys['auth'] ?? ($subscription['auth'] ?? null);

            if (!$p256dh || !$authKey) {
                Log::warning('Web Push subscription tidak memiliki p256dh/auth.');
                return false;
            }

            $webPush = new WebPush([
                'VAPID' => [
                    'subject' => $vapidSubject,
                    'publicKey' => $vapidPublic,
                    'privateKey' => $vapidPrivate,
                ],
            ]);

            $webSubscription = WebPushSubscription::create([
                'endpoint' => $subscription['endpoint'],
                'publicKey' => $p256dh,
                'authToken' => $authKey,
                'contentEncoding' => $subscription['contentEncoding'] ?? 'aes128gcm',
            ]);

            $payload = json_encode([
                'title' => $title,
                'body' => $body,
                'icon' => asset('icons/icon-192x192.png'),
                'url' => $actionUrl ?: url('/guru/dashboard'),
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

            if ($payload === false) {
                Log::error('Gagal membuat payload JSON Web Push.');
                return false;
            }

            $webPush->queueNotification($webSubscription, $payload);

            $success = false;

            foreach ($webPush->flush() as $report) {
                if ($report->isSuccess()) {
                    $success = true;
                    continue;
                }

                Log::warning('Web Push delivery gagal.', [
                    'reason' => $report->getReason(),
                    'expired' => $report->isSubscriptionExpired(),
                ]);

                if ($report->isSubscriptionExpired()) {
                    DeviceGuru::where('push_subscription->endpoint', $subscription['endpoint'])
                        ->update(['push_subscription' => null]);
                }
            }

            return $success;
        } catch (\Throwable $exception) {
            Log::error('Web Push exception.', [
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
