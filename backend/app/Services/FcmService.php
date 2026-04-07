<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    protected string $url = 'https://fcm.googleapis.com/fcm/send';
    protected string $serverKey;

    public function __construct()
    {
        // Masukan Server Key dari Firebase Console di .env kelak
        $this->serverKey = config('services.fcm.server_key', env('FCM_SERVER_KEY', ''));
    }

    /**
     * Mengirim push notification ke satu token perangkat.
     */
    public function sendPush($token, $title, $body, $data = [])
    {
        if (empty($this->serverKey)) {
            Log::warning('FCM Server Key belum diatur. Melewatkan pengiriman notifikasi.');
            return false;
        }

        $payload = [
            'to' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'sound' => 'default',
            ],
            'data' => $data,
            'priority' => 'high',
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $this->serverKey,
                'Content-Type' => 'application/json',
            ])->post($this->url, $payload);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Gagal mengirim FCM: ' . $e->getMessage());
            return false;
        }
    }
}
