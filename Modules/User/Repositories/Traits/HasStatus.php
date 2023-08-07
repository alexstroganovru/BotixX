<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Traits;

use DB;
use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;
use Modules\User\Exceptions\Model\User\UserNotChangeStatus;
use Throwable;

trait HasStatus
{
    public function changeStatus(User $user, UserStatusEnum $status = UserStatusEnum::NEW): void
    {
        try {
            DB::transaction(static fn () => $user->update(['status' => $status]));
        } catch (Throwable $e) {
            report($e);
            throw new UserNotChangeStatus();
        }
    }

    public function changeStatusToNew(User $user): void
    {
        $this->changeStatus($user);
    }

    public function changeStatusToQueue(User $user): void
    {
        $this->changeStatus($user, status: UserStatusEnum::QUEUE);
    }

    public function changeStatusToProcessing(User $user): void
    {
        $this->changeStatus($user, status: UserStatusEnum::PROCESSING);
    }

    public function changeStatusToActive(User $user): void
    {
        $this->changeStatus($user, status: UserStatusEnum::ACTIVE);
    }

    public function changeStatusToPaused(User $user): void
    {
        $this->changeStatus($user, status: UserStatusEnum::PAUSED);
    }

    public function changeStatusToStopped(User $user): void
    {
        $this->changeStatus($user, status: UserStatusEnum::STOPPED);
    }

    public function changeStatusToFailed(User $user): void
    {
        $this->changeStatus($user, status: UserStatusEnum::FAILED);
    }

    public function changeStatusToBlocked(User $user): void
    {
        $this->changeStatus($user, status: UserStatusEnum::BLOCKED);
    }

    public function changeStatusToClosed(User $user): void
    {
        $this->changeStatus($user, status: UserStatusEnum::CLOSED);
    }
}
