<?php

declare(strict_types=1);

namespace Modules\Bot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Bot\Contracts\BotContract;
use Modules\Bot\Contracts\BotRepositoryContract;
use Modules\Bot\Repositories\BotRepository;
use Modules\Bot\Services\BotHub;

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

        $this->app->singleton(BotContract::class, static fn (): BotContract => BotHub::bot($bot));
    }
}
