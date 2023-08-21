<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository;

use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Entities\User\User;

interface UserRepositoryContract
{
    public function data(): UserDataRepositoryContract;

    public function team(): UserTeamRepositoryContract;

    // ---

    public function existsBy(int|string|User $login): bool;

    public function existsById(string $userId): bool;

    public function existsByEntity(User $user): bool;

    public function findBy(int|string|User $login): User;

    public function findById(string $userId): User;

    public function findByEntity(User $user): User;

    public function create(array|CreateUserRequestContract $request): User;

    public function createWithData(array|CreateUserWithDataRequestContract $request): User;
}
