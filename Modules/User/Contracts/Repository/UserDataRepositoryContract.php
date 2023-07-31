<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository;

use Modules\User\Contracts\Data\User\CreateUserDataRequestContract;
use Modules\User\Entities\User\User;
use Modules\User\Entities\User\UserData;

interface UserDataRepositoryContract
{
    public function create(User $user, array|CreateUserDataRequestContract $request): UserData;
}
