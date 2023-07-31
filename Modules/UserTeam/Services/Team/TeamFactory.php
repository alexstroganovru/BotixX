<?php

declare(strict_types=1);

namespace Modules\UserTeam\Services\Team;

use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Contracts\Service\TeamFactoryContract;
use Modules\UserTeam\Contracts\Service\TeamServiceContract;
use Modules\UserTeam\Entities\Team\Team;

final class TeamFactory implements TeamFactoryContract
{
    private Team $team;

    public function withModel(Team $team): self
    {
        $this->team = $team;

        return $this;
    }

    public function make(): TeamServiceContract
    {
        return app()->make(TeamServiceContract::class, [
            'team' => $this->team,
            'repository' => $this->createRepository(),
        ]);
    }

    private function createRepository(): TeamRepositoryContract
    {
        return app()->make(TeamRepositoryContract::class);
    }
}
