<?php

declare(strict_types=1);

namespace Modules\UserTeam\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\UserTeam\Contracts\Repository\TeamDataRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamLogRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamParticipantRepositoryContract;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Contracts\Service\TeamServiceContract;
use Modules\UserTeam\Repositories\TeamDataRepository;
use Modules\UserTeam\Repositories\TeamLogRepository;
use Modules\UserTeam\Repositories\TeamParticipantRepository;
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
        $this->app->bind(TeamLogRepositoryContract::class, TeamLogRepository::class);

        $this->app->bind(TeamParticipantRepositoryContract::class, TeamParticipantRepository::class);

        $this->app->bind(TeamDataRepositoryContract::class, TeamDataRepository::class);
        $this->app->bind(TeamRepositoryContract::class, TeamRepository::class);
    }

    private function services(): void
    {
        $this->app->bind(TeamServiceContract::class, TeamService::class);
    }
}
