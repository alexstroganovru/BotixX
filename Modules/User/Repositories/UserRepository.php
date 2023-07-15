<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use App\Repositories\BaseRepository;
use Modules\User\Contracts\Data\CreateUserRequestContract;
use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Data\User\CreateUserRequest;
use Modules\User\Data\User\CreateUserRequestByEmail;
use Modules\User\Data\User\CreateUserRequestByPhone;
use Modules\User\Data\User\CreateUserRequestByTelegram;
use Modules\User\Entities\User;
use Modules\User\Exceptions\UserNotFound;

final readonly class UserRepository extends BaseRepository implements UserRepositoryContract
{
    public function __construct(
    ) {
    }

    public static function default(): self
    {
        return new self();
    }

    public function findBy(int|string|User $login): User
    {
        if ($login instanceof User) {
            return $this->findByEntity($login);
        }

        if (is_int($login)) {
            return $this->findByTelegramId($login);
        }

        if (isEmail($login)) {
            return $this->findByEmail($login);
        }

        if (isPhone($login)) {
            return $this->findByPhone($login);
        }

        if (isUuid($login)) {
            return $this->findById($login);
        }

        throw new UserNotFound();
    }

    public function findById(string $userId): User
    {
        return User::query()->findOr($userId, static fn () => throw new UserNotFound());
    }

    public function findByEntity(User $user): User
    {
        return $user;
    }

    public function findByPhone(string $phone): User
    {
        return User::query()->where('phone', $phone)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function findByEmail(string $email): User
    {
        return User::query()->where('email', $email)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function findByTelegramId(int $telegramId): User
    {
        return User::query()->where('telegram_id', $telegramId)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function createByDefault(array|CreateUserRequestContract $data): User
    {
        is_array($data) && $data = CreateUserRequest::from($data);

        return $this->_createBy($data);
    }

    public function createByPhone(array|CreateUserRequestByPhone $data): User
    {
        is_array($data) && $data = CreateUserRequestByPhone::from($data);

        return $this->_createBy($data);
    }

    public function createByEmail(array|CreateUserRequestByEmail $data): User
    {
        is_array($data) && $data = CreateUserRequestByEmail::from($data);

        return $this->_createBy($data);
    }

    public function createByTelegram(array|CreateUserRequestByTelegram $data): User
    {
        is_array($data) && $data = CreateUserRequestByTelegram::from($data);

        return $this->_createBy($data);
    }

    private function _createBy(CreateUserRequestContract $data): User
    {
        return User::query()->create($data->toArray());
    }
}
