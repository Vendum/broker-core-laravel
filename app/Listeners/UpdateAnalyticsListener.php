<?php

namespace App\Listeners;

use App\Events\ExchangeCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateAnalyticsListener implements ShouldQueue
{

    use InteractsWithQueue;

    public $queue = 'broker_analytics';

    public $delay = 1;


    public function handle(ExchangeCompleted $event): void
    {
        Log::info("ANALYTICS: Processing stats for transaction {$event->idempotencyKey}");


        $today = now()->format('Y-m-d');

        DB::statement("
            INSERT INTO daily_exchange_stats (day, currency, total_volume, transaction_count)
            VALUES (?, ?, ?, ?)
            ON CONFLICT (day, currency)
            DO UPDATE SET
               total_volume = daily_exchange_stats.total_volume + EXCLUDED.total_volume,
               transaction_count = daily_exchange_stats.transaction_count + 1
        ", [
            $today,
            $event->amountFrom->currency->code,
            $event->amountFrom->amount,
            1
        ]);

        Log::info("ANALYTICS: Daily stats updated for {$event->amountFrom->currency->code}");
    }
}
