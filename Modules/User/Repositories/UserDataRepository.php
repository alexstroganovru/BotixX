<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\User\Contracts\Data\User\CreateUserDataRequestContract;
use Modules\User\Contracts\Repository\UserDataRepositoryContract;
use Modules\User\Data\User\CreateUserDataRequest;
use Modules\User\Entities\User\User;
use Modules\User\Entities\User\UserData;
use Modules\User\Exceptions\Model\User\UserDataNotCreated;
use Throwable;

final readonly class UserDataRepository extends BaseRepository implements UserDataRepositoryContract
{
    public function create(User $user, array|CreateUserDataRequestContract $request): UserData
    {
        is_array($request) && $request = CreateUserDataRequest::from($request);

        try {
            return DB::transaction(static fn (): UserData => $user->data()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new UserDataNotCreated();
        }
    }
}
