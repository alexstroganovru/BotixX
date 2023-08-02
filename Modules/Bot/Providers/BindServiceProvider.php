<?php

declare(strict_types=1);

namespace Modules\Bot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Bot\Contracts\Repository\BotDataRepositoryContract;
use Modules\Bot\Contracts\Repository\BotLogRepositoryContract;
use Modules\Bot\Contracts\Repository\BotParticipantRepositoryContract;
use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Repositories\BotDataRepository;
use Modules\Bot\Repositories\BotLogRepository;
use Modules\Bot\Repositories\BotParticipantRepository;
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
        $this->app->bind(BotParticipantRepositoryContract::class, BotParticipantRepository::class);
        $this->app->bind(BotLogRepositoryContract::class, BotLogRepository::class);
        $this->app->bind(BotDataRepositoryContract::class, BotDataRepository::class);
        $this->app->bind(BotRepositoryContract::class, BotRepository::class);
    }

    private function services(): void
    {
    }
}
