<?php

declare(strict_types=1);

namespace Modules\Bot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\BotConfigContract;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Contracts\Service\BotWebhookContract;
use Modules\Bot\Repositories\BotRepository;
use Modules\Bot\Services\BotManager;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $this->app->bind(BotRepositoryContract::class, BotRepository::class);
    }

    private function services(): void
    {
        $bot = BotRepository::getDefaultBot();

        $botService = BotManager::bot($bot);

        $this->app->singleton(BotContract::class, static fn (): BotContract => $botService);

        $this->app->bind(BotConfigContract::class, static fn (): BotConfigContract => $botService->config());
        $this->app->bind(BotWebhookContract::class, static fn (): BotWebhookContract => $botService->webhook());
    }
}
