<?php

declare(strict_types=1);

namespace Modules\BotixxBot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\BotixxBot\Contracts\Repository\BotixxBotRepositoryContract;
use Modules\BotixxBot\Repositories\BotixxBotRepository;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $this->app->bind(BotixxBotRepositoryContract::class, BotixxBotRepository::class);
    }

    private function services(): void
    {
    }
}
