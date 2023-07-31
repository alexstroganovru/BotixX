<?php

declare(strict_types=1);

namespace Modules\User\Services\User;

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Contracts\Service\UserServiceContract;
use Modules\User\Entities\User\User;

final class UserService implements UserServiceContract
{
    public function __construct(
        private User $user,
        private readonly UserRepositoryContract $repository,
    ) {
    }

    public function get(): User
    {
        return $this->user;
    }

    public function set(User $user): self
    {
        $this->user = $user;

        return $this;
    }
}
