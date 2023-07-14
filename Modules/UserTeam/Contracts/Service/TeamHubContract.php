<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Service;

use Modules\UserTeam\Entities\Team;
use Modules\UserTeam\Services\Team\TeamFactory;

interface TeamHubContract
{
    public static function team(Team $team): TeamServiceContract;

    public static function factory(): TeamFactory;
}
