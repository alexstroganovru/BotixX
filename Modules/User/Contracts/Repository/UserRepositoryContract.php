<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository;

use Modules\User\Contracts\Data\CreateUserRequestContract;
use Modules\User\Data\User\CreateUserRequestByEmail;
use Modules\User\Data\User\CreateUserRequestByPhone;
use Modules\User\Data\User\CreateUserRequestByTelegram;
use Modules\User\Entities\User;

interface UserRepositoryContract
{
    public function findBy(int|string|User $login): User;

    public function findById(string $userId): User;

    public function findByEntity(User $user): User;

    public function findByPhone(string $phone): User;

    public function findByEmail(string $email): User;

    public function findByTelegramId(int $telegramId): User;

    public function createByDefault(array|CreateUserRequestContract $data): User;

    public function createByPhone(array|CreateUserRequestByPhone $data): User;

    public function createByEmail(array|CreateUserRequestByEmail $data): User;

    public function createByTelegram(array|CreateUserRequestByTelegram $data): User;
}
