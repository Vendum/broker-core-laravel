<?php

namespace App\Domain\Services;

interface WebhookServiceInterface {
    public function sendExchangeNotification(int $userId, array $payload): bool;
}
