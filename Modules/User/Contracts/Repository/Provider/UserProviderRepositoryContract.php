<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository\Provider;

use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Entities\User\User;

interface UserProviderRepositoryContract
{
    public function exists(int|string $value): bool;

    public function find(int|string $value): User;

    public function create(array|CreateUserRequestContract $request): User;

    public function createWithData(array|CreateUserWithDataRequestContract $request): User;
}
