<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository;

use Modules\UserTeam\Contracts\Data\Team\CreateTeamDataRequestContract;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamData;

interface TeamDataRepositoryContract
{
    public function create(Team $team, array|CreateTeamDataRequestContract $request): TeamData;
}
