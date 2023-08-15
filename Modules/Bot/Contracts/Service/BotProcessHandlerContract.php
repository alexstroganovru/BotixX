<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;

interface BotProcessHandlerContract
{
    public function linkingUserToBot(User $user): void;

    public function processingUser(User $user): void;

    public function processingTeam(Team $team): void;

    public function processingTeamParticipants(Team $team): void;

    public function processingTeamAdmins(Team $team): void;
}
