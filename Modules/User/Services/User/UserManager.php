<?php

declare(strict_types=1);

namespace Modules\User\Services\User;

use Modules\User\Contracts\Service\UserFactoryContract;
use Modules\User\Contracts\Service\UserManagerContract;
use Modules\User\Contracts\Service\UserServiceContract;
use Modules\User\Entities\User\User;

final class UserManager implements UserManagerContract
{
    public static function user(User $user): UserServiceContract
    {
        return self::factory()
            ->withModel($user)
            ->make();
    }

    public static function factory(): UserFactoryContract
    {
        return new UserFactory();
    }
}
