<?php

declare(strict_types=1);

namespace Modules\ArtBot\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\ArtBot\Contracts\Repository\ArtBotRepositoryContract;
use Modules\ArtBot\Repositories\ArtBotRepository;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $this->app->bind(ArtBotRepositoryContract::class, ArtBotRepository::class);
    }

    private function services(): void
    {
    }
}
