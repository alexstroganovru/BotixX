<?php

declare(strict_types=1);

namespace Modules\UserTeam\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Contracts\Service\TeamServiceContract;
use Modules\UserTeam\Repositories\TeamRepository;
use Modules\UserTeam\Services\Team\TeamService;

final class BindServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    private function repositories(): void
    {
        $repository = TeamRepository::default();

        $this->app->bind(TeamParticipantRepositoryContract::class, static fn () => $repository->participant);
        $this->app->bind(TeamRepositoryContract::class, static fn () => $repository);
    }

    private function services(): void
    {
        $this->app->bind(TeamServiceContract::class, TeamService::class);
    }
}
