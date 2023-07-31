<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Service;

use Modules\User\Entities\User\User;

interface UserFactoryContract
{
    public function withModel(User $user): self;

    public function make(): UserServiceContract;
}
