<?php

declare(strict_types=1);

namespace Modules\User\Services\User;

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Contracts\Service\UserFactoryContract;
use Modules\User\Contracts\Service\UserServiceContract;
use Modules\User\Entities\User\User;

final class UserFactory implements UserFactoryContract
{
    private User $user;

    public function withModel(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function make(): UserServiceContract
    {
        return app()->make(UserServiceContract::class, [
            'user' => $this->user,
            'repository' => $this->createRepository(),
        ]);
    }

    private function createRepository(): UserRepositoryContract
    {
        return app()->make(UserRepositoryContract::class);
    }
}
