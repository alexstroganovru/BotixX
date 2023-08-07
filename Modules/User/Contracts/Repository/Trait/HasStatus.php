<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository\Trait;

use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;

interface HasStatus
{
    public function changeStatus(User $user, UserStatusEnum $status = UserStatusEnum::NEW): void;

    public function changeStatusToNew(User $user): void;

    public function changeStatusToQueue(User $user): void;

    public function changeStatusToProcessing(User $user): void;

    public function changeStatusToActive(User $user): void;

    public function changeStatusToPaused(User $user): void;

    public function changeStatusToStopped(User $user): void;

    public function changeStatusToFailed(User $user): void;

    public function changeStatusToBlocked(User $user): void;

    public function changeStatusToClosed(User $user): void;
}
