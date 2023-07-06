<?php

declare(strict_types=1);

namespace Modules\Bot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\ArtBot\Services\ArtBot;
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

    public function provides(): array
    {
        return [
            ArtBot::class,
            BotContract::class,
            BotRepository::getDefaultBot()->getSlug(),
        ];
    }

    private function repositories(): void
    {
        $this->app->bind(BotRepositoryContract::class, BotRepository::class);
    }

    private function services(): void
    {
        $bot = BotRepository::getDefaultBot();

        $this->app->singleton(BotContract::class, static fn (): ArtBot => BotHub::bot($bot));

        $this->app->alias(BotContract::class, $bot->getSlug());
        $this->app->alias(BotContract::class, ArtBot::class);
    }
}
