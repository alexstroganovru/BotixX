<?php

declare(strict_types=1);

namespace Modules\UserTeam\Services\Team;

use Modules\UserTeam\Contracts\Service\TeamFactoryContract;
use Modules\UserTeam\Contracts\Service\TeamManagerContract;
use Modules\UserTeam\Contracts\Service\TeamServiceContract;
use Modules\UserTeam\Entities\Team\Team;

final class TeamManager implements TeamManagerContract
{
    public static function team(Team $team): TeamServiceContract
    {
        return self::factory()
            ->withModel($team)
            ->make();
    }

    public static function factory(): TeamFactoryContract
    {
        return new TeamFactory();
    }
}
