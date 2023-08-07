<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository\Trait;

use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;

interface HasStatus
{
    public function changeStatus(Team $team, TeamStatusEnum $status = TeamStatusEnum::NEW): void;

    public function changeStatusToNew(Team $team): void;

    public function changeStatusToQueue(Team $team): void;

    public function changeStatusToProcessing(Team $team): void;

    public function changeStatusToActive(Team $team): void;

    public function changeStatusToPaused(Team $team): void;

    public function changeStatusToStopped(Team $team): void;

    public function changeStatusToFailed(Team $team): void;

    public function changeStatusToBlocked(Team $team): void;

    public function changeStatusToClosed(Team $team): void;
}
