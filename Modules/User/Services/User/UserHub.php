<?php

declare(strict_types=1);

namespace Modules\User\Services\User;

use Modules\User\Contracts\Service\UserHubContract;
use Modules\User\Contracts\Service\UserServiceContract;
use Modules\User\Entities\User;

final class UserHub implements UserHubContract
{
    public static function user(User $user): UserServiceContract
    {
        return self::factory()
            ->withModel($user)
            ->make();
    }

    public static function factory(): UserFactory
    {
        return new UserFactory();
    }
}
