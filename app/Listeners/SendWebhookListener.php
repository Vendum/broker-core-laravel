<?php

namespace App\Listeners;

use App\Domain\Services\WebhookServiceInterface;
use App\Events\ExchangeCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendWebhookListener implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'broker_webhooks';
    public $tries = 3;
    public $backoff = [10, 30, 60];
    public function __construct(private WebhookServiceInterface $webhookService)
    { }


    public function handle(ExchangeCompleted $event): void
    {
        $payload = [
            'idempotency_key' => $event->idempotencyKey,
            'user_id' => $event->userId,
            'from' => [
                'amount' => $event->amountFrom->amount,
                'currency' => $event->amountFrom->currency->code
            ],
            'to' => [
                'amount' => $event->amountTo->amount,
                'currency' => $event->amountTo->currency->code
            ],
            'timestamp' => now()->toIso8601String()
        ];

        $this->webhookService->sendExchangeNotification($event->userId, $payload);
    }

    public function failed(ExchangeCompleted $event, Throwable $exception): void {
        $fileName = "failed_webhooks/exchange_{$event->idempotencyKey}.json";

        $data = [
            'event' => $event,
            'error' => $exception->getMessage(),
            'failed_at' => now()->toDateTimeString()
        ];

        Storage::disk('local')->put($fileName, json_encode($data, JSON_PRETTY_PRINT));

        Log::critical("WEBHOOK_FATAL: Payload saved to storage for manual recovery: $fileName");
    }
}
