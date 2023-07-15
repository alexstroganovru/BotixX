<?php

declare(strict_types=1);

namespace Modules\UserTeam\Services\Team;

use Modules\UserTeam\Contracts\Service\TeamHubContract;
use Modules\UserTeam\Contracts\Service\TeamServiceContract;
use Modules\UserTeam\Entities\Team;

final class TeamHub implements TeamHubContract
{
    public static function team(Team $team): TeamServiceContract
    {
        return self::factory()
            ->withModel($team)
            ->make();
    }

    public static function factory(): TeamFactory
    {
        return new TeamFactory();
    }
}
