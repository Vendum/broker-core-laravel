<?php

namespace App\Infrastructure\Services;

use App\Domain\Services\WebhookServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PartnerWebhookService implements WebhookServiceInterface {
    public function sendExchangeNotification(int $userId, array $payload): bool
    {
        $signature = hash_hmac('sha256', json_encode($payload), config('app.key'));

        Log::info("WEBHOOK_SERVICE: Sending signed payload to partner system", [
            'user_id' => $userId,
            'signature' => $signature
        ]);

//
        if (rand(1, 10) <= 7) {
            throw new \Exception("Network timeout or 500 Internal Server Error from Partner API");
        }

        return true;
    }
}
