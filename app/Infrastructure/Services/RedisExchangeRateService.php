<?php

namespace App\Infrastructure\Services;

use App\Domain\Services\ExchangeRateServiceInterface;
use App\Domain\ValueObjects\Currency;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;

class RedisExchangeRateService implements ExchangeRateServiceInterface {
    public function getRate(Currency $from, Currency $to): float
    {
        // TODO: Implement getRate() method.

        $pair = "{$from->code}_{$to->code}";

        $cachedRate = Redis::get("exchange_rates:$pair");
        if ($cachedRate) {
            Log::info("RATE: [$pair] fetched from Redis. Token saved!");
            return (float) $cachedRate;
        }

        Log::warning("RATE: [$pair] not in cache. Calling External API (Token Spent)...");

        $rate = $this->callExternalApi($from, $to);

        Redis::setex("exchange_rates:$pair", 3600, $rate);

        return $rate;
    }

    private function callExternalApi(Currency $from, Currency $to): float
    {

        $rates = [
            'USD_RUB' => 91.50,
            'RUB_USD' => 0.011,
        ];

        return $rates["{$from->code}_{$to->code}"] ?? throw new \Exception("Rate not found even in External API");
    }
}
