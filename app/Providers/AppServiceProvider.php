<?php

namespace App\Providers;

use App\Domain\Services\WebhookServiceInterface;
use App\Infrastructure\Services\PartnerWebhookService;
use App\Infrastructure\Services\RedisExchangeRateService;
use App\Listeners\SendWebhookListener;
use App\Listeners\UpdateAnalyticsListener;
use Illuminate\Support\ServiceProvider;
use App\Domain\Repositories\WalletRepositoryInterface;
use App\Infrastructure\Repositories\EloquentWalletRepository;
use App\Domain\Services\ExchangeRateServiceInterface;
use App\Infrastructure\Services\FakeExchangeRateService;
use App\Events\ExchangeCompleted;
use App\Listeners\RiskCheckListener;
use Illuminate\Support\Facades\Event;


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

        $this->app->bind(
            WebhookServiceInterface::class,
            PartnerWebhookService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(ExchangeCompleted::class, [RiskCheckListener::class, 'handle']);
        Event::listen(ExchangeCompleted::class, [UpdateAnalyticsListener::class, 'handle']);
        Event::listen(ExchangeCompleted::class, [SendWebhookListener::class, 'handle']);
    }
}
