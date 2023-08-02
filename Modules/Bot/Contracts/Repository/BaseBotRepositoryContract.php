<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;

interface BaseBotRepositoryContract
{
    public function identification(Team $team, User $user): Team;
}
