<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Providers;

use DB;
use Modules\User\Contracts\Data\User\CreateUserRequestContract;
use Modules\User\Contracts\Data\User\CreateUserWithDataRequestContract;
use Modules\User\Contracts\Repository\Provider\UserProviderRepositoryContract;
use Modules\User\Data\User\CreateUserDataRequest;
use Modules\User\Data\User\CreateUserRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotCreated;
use Throwable;

abstract class AbstractRepositoryProvider implements UserProviderRepositoryContract
{
    public function create(array|CreateUserRequestContract $request): User
    {
        try {
            return DB::transaction(static fn (): User => User::query()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new UserNotCreated();
        }
    }

    public function createWithData(array|CreateUserWithDataRequestContract $request): User
    {
        try {
            return DB::transaction(function () use ($request): User {
                $user = $this->create(CreateUserRequest::from($request));

                $user->data()->create(CreateUserDataRequest::from($request)->toArray());

                return $user->fresh();
            });
        } catch (Throwable) {
            throw new UserNotCreated();
        }
    }
}
