<?php

namespace App\Application\Actions\Wallet;

use App\Domain\Repositories\WalletRepositoryInterface;
use App\Domain\Services\ExchangeRateServiceInterface;
use App\Domain\ValueObjects\Currency;
use App\Domain\ValueObjects\Money;
use App\Jobs\NotifyWalletUpdateJob;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
class ExchangeMoneyAction {
    public function __construct(private WalletRepositoryInterface $walletRepository, private ExchangeRateServiceInterface $rateService) {

    }

    public function execute(int $userId, Money $moneyFrom, Currency $currencyTo, string $idempotencyKey): void {
        DB::transaction(function () use ($userId, $moneyFrom, $currencyTo, $idempotencyKey) {

            $existing = \App\Models\Transaction::where('idempotency_key', $idempotencyKey)->first();

            if ($existing) {
                return;
            }

            $walletFrom = $this->walletRepository->findWithLock($userId, $moneyFrom->currency);
            if (!$walletFrom) {
                throw new InvalidArgumentException("Wallet for currency {$moneyFrom->currency->code} not found");
            }

            $walletTo = $this->walletRepository->findWithLock($userId, $currencyTo);
            if (!$walletTo) {
                $walletTo = $this->walletRepository->createForUser($userId, $currencyTo);
            }

            $currencyFunds = new Money($walletFrom->balance, $moneyFrom->currency);

            $newFundsFrom = $currencyFunds->subtract($moneyFrom);

            $rate = $this->rateService->getRate($moneyFrom->currency, $currencyTo);

            $convertedAmount = (int) round($moneyFrom->amount * $rate);
            $moneyTo = new Money($convertedAmount, $currencyTo);

            $walletFrom->balance = $newFundsFrom->amount;
            $walletTo->balance += $moneyTo->amount;

            $this->walletRepository->save($walletFrom);
            $this->walletRepository->save($walletTo);

            $this->walletRepository->createTransaction([
                'wallet_id' => $walletFrom->id,
                'type' => 'exchange_out',
                'amount' => $moneyFrom->amount,
                'currency' => $moneyFrom->currency->code,
                'idempotency_key' => $idempotencyKey,
                'exchange_details' => ['rate' => $rate, 'target_wallet' => $walletTo->id]
            ]);

            $this->walletRepository->createTransaction([
                'wallet_id' => $walletTo->id,
                'type' => 'exchange_in',
                'amount' => $moneyTo->amount,
                'currency' => $currencyTo->code,
                'idempotency_key' => $idempotencyKey . '_in'
            ]);
        });

        NotifyWalletUpdateJob::dispatch(
            $userId,
            "Exchange of {$moneyFrom->amount} {$moneyFrom->currency->code} to {$currencyTo->code} successful!"
        );
    }
}
