<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\WalletRepositoryInterface;
use App\Domain\ValueObjects\Currency;
use App\Models\Wallet;

class EloquentWalletRepository implements WalletRepositoryInterface {
    public function findWithLock(int $userId, Currency $currency): ?Wallet
    {
        return Wallet::where('user_id', $userId)
            ->where('currency', $currency->code)
            ->lockForUpdate()
            ->first();
    }

    public function save(Wallet $wallet): void
    {
        $wallet->save();
    }

    public function createForUser(int $userId, Currency $currency): Wallet {
        return Wallet::create([
            'user_id' => $userId,
            'currency' => $currency->code,
            'balance' => 0
        ]);
    }

    public function createTransaction(array $data): void
    {
        // TODO: Implement createTransaction() method.

        \App\Models\Transaction::create($data);
    }
}
