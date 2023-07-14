<?php

declare(strict_types=1);

namespace Modules\User\Services\User;

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Contracts\Service\UserServiceContract;
use Modules\User\Entities\User;

final readonly class UserService implements UserServiceContract
{
    public function __construct(
        private User $user,
        private UserRepositoryContract $repository,
    ) {
    }
}
