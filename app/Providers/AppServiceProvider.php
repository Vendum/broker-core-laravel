<?php

namespace App\Providers;

use App\Infrastructure\Services\RedisExchangeRateService;
use Illuminate\Support\ServiceProvider;
use App\Domain\Repositories\WalletRepositoryInterface;
use App\Infrastructure\Repositories\EloquentWalletRepository;
use App\Domain\Services\ExchangeRateServiceInterface;
use App\Infrastructure\Services\FakeExchangeRateService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            WalletRepositoryInterface::class,
            EloquentWalletRepository::class
        );

        $this->app->bind(
            ExchangeRateServiceInterface::class,
            RedisExchangeRateService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
