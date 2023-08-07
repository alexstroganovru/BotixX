<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Entities\Team\Team;

interface BaseBotRepositoryContract
{
    public function bot(): BotRepositoryContract;

    public function user(): UserRepositoryContract;

    public function team(): TeamRepositoryContract;

    // ---

    public function identification(Team $team, User $user): Team;

    public function identificationAndAddParticipantIfNotFound(Team $team, User $user): Team;
}
