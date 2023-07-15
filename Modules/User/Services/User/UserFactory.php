<?php

declare(strict_types=1);

namespace Modules\User\Services\User;

use Modules\User\Contracts\Service\UserServiceContract;
use Modules\User\Entities\User;
use Modules\User\Repositories\UserRepository;

final class UserFactory
{
    private User $user;

    public function withModel(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function make(): UserServiceContract
    {
        $repository = UserRepository::default();

        return new UserService($this->user, $repository);
    }
}
