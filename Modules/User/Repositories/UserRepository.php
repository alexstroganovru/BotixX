<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Contracts\Repository\Provider\HasEmailProvider;
use Modules\User\Contracts\Repository\Provider\HasPhoneProvider;
use Modules\User\Contracts\Repository\Provider\HasTelegramProvider;
use Modules\User\Contracts\Repository\UserDataRepositoryContract;
use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\User\Data\User\CreateUserDataRequest;
use Modules\User\Data\User\CreateUserRequest;
use Modules\User\Data\User\CreateUserWithDataRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotCreated;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\User\Repositories\Traits\Provider\HasProviders;
use Throwable;

final readonly class UserRepository extends BaseRepository implements HasEmailProvider, HasPhoneProvider, HasTelegramProvider, UserRepositoryContract
{
    use HasProviders;

    public function __construct(
        public UserDataRepositoryContract $data,
    ) {
    }

    public function findBy(int|string|User $login): User
    {
        if ($login instanceof User) {
            return $this->findByEntity($login);
        }

        if (self::class instanceof HasPhoneProvider && isPhone($login)) {
            return $this->findByPhone($login);
        }

        if (self::class instanceof HasEmailProvider && isEmail($login)) {
            return $this->findByEmail($login);
        }

        if (self::class instanceof HasTelegramProvider && is_int($login)) {
            return $this->findByTelegram($login);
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

                $this->data->create($user, CreateUserDataRequest::from($request));

                return $user;
            });
        } catch (Throwable) {
            throw new UserNotCreated();
        }
    }
}
