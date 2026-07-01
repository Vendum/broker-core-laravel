<?php

namespace App\Domain\Services;

use App\Domain\ValueObjects\Currency;

interface ExchangeRateServiceInterface
{
    public function getRate(Currency $from, Currency $to): float;
}
