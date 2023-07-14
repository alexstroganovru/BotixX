<?php

declare(strict_types=1);

namespace Modules\UserTeam\Services\Team;

use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Contracts\Service\TeamServiceContract;
use Modules\UserTeam\Entities\Team;

final readonly class TeamService implements TeamServiceContract
{
    public function __construct(
        private Team $team,
        private TeamRepositoryContract $repository,
    ) {
    }
}
