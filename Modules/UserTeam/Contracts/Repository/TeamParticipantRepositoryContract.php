<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository;

use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;

interface TeamParticipantRepositoryContract
{
    public function addNew(Team $team, User $user): TeamParticipant;
}
