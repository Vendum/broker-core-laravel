<?php

namespace App\Infrastructure\Services;

use App\Domain\Services\ExchangeRateServiceInterface;
use App\Domain\ValueObjects\Currency;
use Illuminate\Support\Facades\Redis;

class RedisExchangeRateService implements ExchangeRateServiceInterface {
    public function getRate(Currency $from, Currency $to): float
    {
        // TODO: Implement getRate() method.

        $pair = "{$from->code}_{$to->code}";

        $rate = Redis::get($pair);

        if (!$rate) {

            throw new \Exception("Курс для пары $pair временно недоступен в кэше.");
        }

        return (float) $rate;
    }
}
