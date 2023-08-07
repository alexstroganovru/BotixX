<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository\Provider;

use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamWithDataRequestContract;
use Modules\UserTeam\Entities\Team\Team;

interface TeamProviderRepositoryContract
{
    public function exists(int|string $value): bool;

    public function find(int|string $value): Team;

    public function create(array|CreateTeamRequestContract $request): Team;

    public function createWithData(array|CreateTeamWithDataRequestContract $request): Team;
}
