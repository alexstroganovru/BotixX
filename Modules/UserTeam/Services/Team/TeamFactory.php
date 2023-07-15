<?php

declare(strict_types=1);

namespace Modules\UserTeam\Services\Team;

use Modules\UserTeam\Contracts\Service\TeamServiceContract;
use Modules\UserTeam\Entities\Team;
use Modules\UserTeam\Repositories\TeamRepository;

final class TeamFactory
{
    private Team $team;

    public function withModel(Team $team): self
    {
        $this->team = $team;

        return $this;
    }

    public function make(): TeamServiceContract
    {
        $repository = TeamRepository::default();

        return new TeamService($this->team, $repository);
    }
}
