<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits\Participant;

use DB;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantStatusEnum;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotChangeStatus;
use Throwable;

trait HasStatus
{
    public function changeStatus(
        TeamParticipant $teamParticipant,
        TeamParticipantStatusEnum $status = TeamParticipantStatusEnum::ACTIVE,
    ): void {
        try {
            DB::transaction(static fn () => $teamParticipant->update(['status' => $status]));
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotChangeStatus();
        }
    }

    public function changeStatusToActive(TeamParticipant $teamParticipant): void
    {
        $this->changeStatus($teamParticipant);
    }

    public function changeStatusToMuted(TeamParticipant $teamParticipant): void
    {
        $this->changeStatus($teamParticipant, status: TeamParticipantStatusEnum::MUTED);
    }

    public function changeStatusToDemoted(TeamParticipant $teamParticipant): void
    {
        $this->changeStatus($teamParticipant, status: TeamParticipantStatusEnum::DEMOTED);
    }

    public function changeStatusToBanned(TeamParticipant $teamParticipant): void
    {
        $this->changeStatus($teamParticipant, status: TeamParticipantStatusEnum::BANNED);
    }

    public function changeStatusToRemoved(TeamParticipant $teamParticipant): void
    {
        $this->changeStatus($teamParticipant, status: TeamParticipantStatusEnum::REMOVED);
    }
}
