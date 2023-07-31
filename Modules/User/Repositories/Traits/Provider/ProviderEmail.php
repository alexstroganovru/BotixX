<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Traits\Provider;

use Modules\User\Data\User\Provider\Email\CreateUserByEmailRequest;
use Modules\User\Data\User\Provider\Email\CreateUserWithDataByEmailRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotFound;

trait ProviderEmail
{
    public function findByEmail(string $email): User
    {
        return User::query()->where('email', $email)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function createByEmail(array|CreateUserByEmailRequest $request): User
    {
        is_array($request) && $request = CreateUserByEmailRequest::from($request);

        return $this->create($request);
    }

    public function createWithDataByEmail(array|CreateUserWithDataByEmailRequest $request): User
    {
        is_array($request) && $request = CreateUserWithDataByEmailRequest::from($request);

        return $this->createWithData($request);
    }
}
