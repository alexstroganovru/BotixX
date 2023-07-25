<?php

declare(strict_types=1);

namespace Modules\Bot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\ArtBot\Services\ArtBotConfig;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Contracts\Service\BotConfigContract;
use Modules\Bot\Repositories\BotRepository;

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
        $this->app->bind(ArtBotConfig::class, static fn (): BotConfigContract => ArtBotRepository::getConfig());
    }
}
