<?php

namespace App\Listeners;

use App\Events\ExchangeCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class RiskCheckListener implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'broker_risk_management';

    public $delay = 1;


    public function handle(ExchangeCompleted $event): void
    {
        Log::info("RISK CHECK: Start analyzing transaction {$event->idempotencyKey}");

        $amountInUsd = $event->amountFrom->currency->code === 'USD'
            ? $event->amountFrom->amount
            : $event->amountTo->amount
        ;

        if ($amountInUsd > 500000) {
            Log::warning("!!! RISK ALERT !!! User ID: {$event->userId} attempted a large exchange. Manual review required.");
        } else {
            Log::info("RISK CHECK: Transaction {$event->idempotencyKey} passed.");
        }
    }
}
