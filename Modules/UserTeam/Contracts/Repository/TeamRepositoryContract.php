<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository;

use Modules\UserTeam\Contracts\Data\Team\AddTeamLogRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamLog;

interface TeamRepositoryContract
{
    public function findBy(string|Team $team): Team;

    public function findById(string $teamId): Team;

    public function findByEntity(Team $team): Team;

    public function create(array|CreateTeamRequestContract $request): Team;

    public function createWithData(array|CreateTeamWithDataRequestContract $request): Team;

    public function addLog(Team $team, array|AddTeamLogRequestContract $request): ?TeamLog;
}
