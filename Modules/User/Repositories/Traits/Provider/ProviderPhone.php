<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Traits\Provider;

use Modules\User\Data\User\Provider\Phone\CreateUserByPhoneRequest;
use Modules\User\Data\User\Provider\Phone\CreateUserWithDataByPhoneRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotFound;

trait ProviderPhone
{
    public function findByPhone(string $phone): User
    {
        return User::query()->where('phone', $phone)
            ->firstOr(static fn () => throw new UserNotFound());
    }

    public function createByPhone(array|CreateUserByPhoneRequest $request): User
    {
        is_array($request) && $request = CreateUserByPhoneRequest::from($request);

        return $this->create($request);
    }

    public function createWithDataByPhone(array|CreateUserWithDataByPhoneRequest $request): User
    {
        is_array($request) && $request = CreateUserWithDataByPhoneRequest::from($request);

        return $this->createWithData($request);
    }
}
