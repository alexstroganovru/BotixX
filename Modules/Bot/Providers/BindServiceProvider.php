<?php

declare(strict_types=1);

namespace Modules\Bot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Bot\Contracts\BotRepositoryContract;
use Modules\Bot\Contracts\BotServiceContract;
use Modules\Bot\Repositories\BotRepository;
use Modules\Bot\Services\BotService;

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
        $service = new BotService(bot: BotRepository::getDefaultBot());

        $this->app->bind(BotServiceContract::class, static fn () => $service);
    }
}
