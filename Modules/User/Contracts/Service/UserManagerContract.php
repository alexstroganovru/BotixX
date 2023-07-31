<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Service;

use Modules\User\Entities\User\User;

interface UserManagerContract
{
    public static function user(User $user): UserServiceContract;

    public static function factory(): UserFactoryContract;
}
