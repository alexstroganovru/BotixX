<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Providers;

use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Data\User\Provider\Phone\CreateUserByPhoneRequest;
use Modules\User\Data\User\Provider\Phone\CreateUserWithDataByPhoneRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotFound;

final class UserPhoneProviderRepository extends AbstractRepositoryProvider
{
    public function exists(int|string $phone): bool
    {
        return User::query()->where('phone', $phone)->exists();
    }

    public function find(int|string $phone): User
    {
        return User::query()->where('phone', $phone)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function create(array|CreateUserRequestContract|CreateUserByPhoneRequest $request): User
    {
        is_array($request) && $request = CreateUserByPhoneRequest::from($request);

        return parent::create($request);
    }

    public function createWithData(
        array|CreateUserWithDataRequestContract|CreateUserWithDataByPhoneRequest $request,
    ): User {
        is_array($request) && $request = CreateUserWithDataByPhoneRequest::from($request);

        return parent::createWithData($request);
    }
}
