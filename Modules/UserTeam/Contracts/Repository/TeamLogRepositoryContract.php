<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository;

use Modules\UserTeam\Contracts\Data\Team\AddTeamLogRequestContract;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamLog;

interface TeamLogRepositoryContract
{
    public function add(Team $team, array|AddTeamLogRequestContract $request): ?TeamLog;
}
