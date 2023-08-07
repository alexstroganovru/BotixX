<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Providers;

use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Data\User\Provider\Email\CreateUserByEmailRequest;
use Modules\User\Data\User\Provider\Email\CreateUserWithDataByEmailRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotFound;

final class UserEmailProviderRepository extends AbstractRepositoryProvider
{
    public function exists(int|string $email): bool
    {
        return User::query()->where('email', $email)->exists();
    }

    public function find(int|string $email): User
    {
        return User::query()->where('email', $email)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function create(array|CreateUserRequestContract|CreateUserByEmailRequest $request): User
    {
        is_array($request) && $request = CreateUserByEmailRequest::from($request);

        return parent::create($request);
    }

    public function createWithData(
        array|CreateUserWithDataRequestContract|CreateUserWithDataByEmailRequest $request,
    ): User {
        is_array($request) && $request = CreateUserWithDataByEmailRequest::from($request);

        return parent::createWithData($request);
    }
}
