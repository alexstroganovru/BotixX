<?php

declare(strict_types=1);

namespace Modules\DefaultBot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\DefaultBot\Contracts\Repository\DefaultBotRepositoryContract;
use Modules\DefaultBot\Repositories\DefaultBotRepository;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $this->app->bind(DefaultBotRepositoryContract::class, DefaultBotRepository::class);
        $this->app->bind(BaseBotRepositoryContract::class, DefaultBotRepository::class);
    }

    private function services(): void
    {
    }
}
