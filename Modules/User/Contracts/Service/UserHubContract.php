<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Service;

use Modules\User\Entities\User;
use Modules\User\Services\User\UserFactory;

interface UserHubContract
{
    public static function user(User $user): UserServiceContract;

    public static function factory(): UserFactory;
}
