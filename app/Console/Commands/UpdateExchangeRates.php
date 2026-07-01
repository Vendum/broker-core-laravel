<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

#[Signature('rates:update')]
#[Description('Имитация обновления курсов валют из внешнего API')]
class UpdateExchangeRates extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $rates = [
            'USD_RUB' => 91.20,
            'EUR_RUB' => 99.10,
            'BTC_USD' => 65000.00,
        ];

        foreach ($rates  as $pair => $rate) {
            Redis::set("exchange_rates:$pair", $rate);
            $this->info("Курс $pair обновлен: $rate");
        }

        $this->info('Все курсы успешно загружены в Redis!');
    }
}
