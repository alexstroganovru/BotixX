<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Process\Traits;

use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;

trait Team
{
    public function linkingUserToBot(User $user): void
    {
        ! $this->repository->bot()->participant()->existsBy($this->bot, $user) &&
        $this->repository->bot()->participant()->attach($this->bot, $user);
    }

    public function processingUser(User $user): void
    {
        $user->status === UserStatusEnum::NEW &&
        $this->repository->user()->changeStatusToActive($user);
        // TODO: Process the received user data
    }
}
