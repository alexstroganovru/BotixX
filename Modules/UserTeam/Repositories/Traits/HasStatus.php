<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits;

use DB;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotChangeStatus;
use Throwable;

trait HasStatus
{
    public function changeStatus(Team $team, TeamStatusEnum $status = TeamStatusEnum::NEW): void
    {
        try {
            DB::transaction(static fn () => $team->update(['status' => $status]));
        } catch (Throwable $e) {
            report($e);
            throw new TeamNotChangeStatus();
        }
    }

    public function changeStatusToNew(Team $team): void
    {
        $this->changeStatus($team);
    }

    public function changeStatusToQueue(Team $team): void
    {
        $this->changeStatus($team, status: TeamStatusEnum::QUEUE);
    }

    public function changeStatusToProcessing(Team $team): void
    {
        $this->changeStatus($team, status: TeamStatusEnum::PROCESSING);
    }

    public function changeStatusToActive(Team $team): void
    {
        $this->changeStatus($team, status: TeamStatusEnum::ACTIVE);
    }

    public function changeStatusToPaused(Team $team): void
    {
        $this->changeStatus($team, status: TeamStatusEnum::PAUSED);
    }

    public function changeStatusToStopped(Team $team): void
    {
        $this->changeStatus($team, status: TeamStatusEnum::STOPPED);
    }

    public function changeStatusToFailed(Team $team): void
    {
        $this->changeStatus($team, status: TeamStatusEnum::FAILED);
    }

    public function changeStatusToBlocked(Team $team): void
    {
        $this->changeStatus($team, status: TeamStatusEnum::BLOCKED);
    }

    public function changeStatusToClosed(Team $team): void
    {
        $this->changeStatus($team, status: TeamStatusEnum::CLOSED);
    }
}
