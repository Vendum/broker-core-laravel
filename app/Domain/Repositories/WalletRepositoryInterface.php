<?php

namespace App\Domain\Repositories;

use App\Domain\ValueObjects\Currency;
use App\Models\Wallet;

interface WalletRepositoryInterface
{
    public function findWithLock(int $userId, Currency $currency): ?Wallet;

    public function save(Wallet $wallet): void;

    public function createForUser(int $userId, Currency $currency): Wallet;

    public function createTransaction(array $data): void;
}
