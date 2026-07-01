<?php

namespace Tests\Feature;

use App\Application\Actions\Wallet\ExchangeMoneyAction;
use App\Domain\ValueObjects\Money;
use App\Domain\ValueObjects\Currency;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class WalletExchangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_exchange_money_from_usd_to_rub(): void {
        $user = User::factory()->create();

        $usdWallet = Wallet::create([
            'user_id' => $user->id,
            'currency' => 'USD',
            'balance' => 10000,
        ]);

        $walletRepository = app(\App\Infrastructure\Repositories\EloquentWalletRepository::class);
        $rateService = app(\App\Infrastructure\Services\FakeExchangeRateService::class);
        $action = new \App\Application\Actions\Wallet\ExchangeMoneyAction(
            $walletRepository,
            $rateService
        );



        $amountToExchange = new Money(5000, new Currency('USD'));

        $targetCurrency = new Currency('RUB');

        $idempotencyKeyTestExchange = (string) Str::uuid();





        $action->execute($user->id, $amountToExchange, $targetCurrency, $idempotencyKeyTestExchange);
        $action->execute($user->id, $amountToExchange, $targetCurrency, $idempotencyKeyTestExchange);

        $this->assertDatabaseCount('transactions', 2);

        $this->assertDatabaseHas('wallets', [
            'id' => $usdWallet->id,
            'balance' => 5000,
            'currency' => 'USD',
        ]);

        $this->assertDatabaseHas('wallets', [
            'user_id' => $user->id,
            'currency' => 'RUB',
            'balance' => 452500
        ]);
    }
}
