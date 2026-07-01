<?php


namespace App\Infrastructure\Services;


use App\Domain\Services\ExchangeRateServiceInterface;
use App\Domain\ValueObjects\Currency;

class FakeExchangeRateService implements ExchangeRateServiceInterface {
    private array $rates = [
        'USD_RUB' => 90.50,
        'RUB_USD' => 0.011,
        'EUR_RUB' => 98.00,
        'USD_EUR' => 0.92,
        'EUR_USD' => 1.08,
    ];

    public function getRate(Currency $from, Currency $to): float
    {
        // TODO: Implement getRate() method.

        $pair = "{$from->code}_{$to->code}";

        if (isset($this->rates[$pair])) {
            return $this->rates[$pair];
        }

        throw new \InvalidArgumentException("Exchange rate for {$pair} not supported.");
    }
}
