<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Contracts\Repository\Trait\HasProviders;
use Modules\User\Contracts\Repository\Trait\HasStatus;
use Modules\User\Contracts\Repository\UserDataRepositoryContract;
use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Contracts\Repository\UserTeamRepositoryContract;
use Modules\User\Data\User\CreateUserDataRequest;
use Modules\User\Data\User\CreateUserRequest;
use Modules\User\Data\User\CreateUserWithDataRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotCreated;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\User\Repositories\Traits\HasProviders as HasProvidersTrait;
use Modules\User\Repositories\Traits\HasStatus as HasStatusTrait;
use Throwable;

final readonly class UserRepository extends BaseRepository implements HasProviders, HasStatus, UserRepositoryContract
{
    use HasProvidersTrait;
    use HasStatusTrait;

    public function __construct(
        public UserDataRepositoryContract $data,
        public UserTeamRepositoryContract $team,
    ) {
    }

    public function data(): UserDataRepositoryContract
    {
        return $this->data;
    }

    public function team(): UserTeamRepositoryContract
    {
        return $this->team;
    }

    // ---

    public function existsBy(int|string|User $login): bool
    {
        if ($login instanceof User) {
            return $this->existsByEntity($login);
        }

        if (self::class instanceof HasProviders) {
            if (isPhone($login)) {
                return $this->existsByPhone($login);
            }
            if (isEmail($login)) {
                return $this->existsByEmail($login);
            }
            if (is_int($login)) {
                return $this->existsByTelegram($login);
            }
        }

        if (isUuid($login)) {
            return $this->existsById($login);
        }

        return false;
    }

    public function existsById(string $userId): bool
    {
        return User::query()->whereKey($userId)->exists();
    }

    public function existsByEntity(User $user): bool
    {
        return $this->existsById($user->getKey());
    }

    public function findBy(int|string|User $login): User
    {
        if ($login instanceof User) {
            return $this->findByEntity($login);
        }

        if (self::class instanceof HasProviders) {
            if (isPhone($login)) {
                return $this->findByPhone($login);
            }
            if (isEmail($login)) {
                return $this->findByEmail($login);
            }
            if (is_int($login)) {
                return $this->findByTelegram($login);
            }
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
        return $this->findById($user->getKey());
    }

    public function create(array|CreateUserRequestContract $request): User
    {
        is_array($request) && $request = CreateUserRequest::from($request);

        try {
            return DB::transaction(static fn (): User => User::query()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new UserNotCreated();
        }
    }

    public function createWithData(array|CreateUserWithDataRequestContract $request): User
    {
        is_array($request) && $request = CreateUserWithDataRequest::from($request);

        try {
            return DB::transaction(function () use ($request): User {
                $user = $this->create(CreateUserRequest::from($request));

                $this->data()->create($user, CreateUserDataRequest::from($request));

                return $user;
            });
        } catch (Throwable) {
            throw new UserNotCreated();
        }
    }
}
