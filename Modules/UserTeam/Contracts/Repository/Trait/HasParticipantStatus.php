<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository\Trait;

use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantStatusEnum;

interface HasParticipantStatus
{
    public function changeStatus(
        TeamParticipant $teamParticipant,
        TeamParticipantStatusEnum $status = TeamParticipantStatusEnum::ACTIVE,
    ): void;

    public function changeStatusToActive(TeamParticipant $teamParticipant): void;

    public function changeStatusToMuted(TeamParticipant $teamParticipant): void;

    public function changeStatusToDemoted(TeamParticipant $teamParticipant): void;

    public function changeStatusToBanned(TeamParticipant $teamParticipant): void;

    public function changeStatusToRemoved(TeamParticipant $teamParticipant): void;
}
