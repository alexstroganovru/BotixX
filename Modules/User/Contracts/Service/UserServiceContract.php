<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Service;

use Modules\User\Entities\User\User;

interface UserServiceContract
{
    public function get(): User;

    public function set(User $user): self;
}
