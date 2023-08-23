<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Support\Collection;
use Modules\User\Contracts\Repository\UserTeamRepositoryContract;
use Modules\User\Entities\User\User;

final readonly class UserTeamRepository extends BaseRepository implements UserTeamRepositoryContract
{
    public function getAvailableForManagement(User $user): Collection
    {
        return $user->ownTeamList()->with('data')->oldest()->get();
    }
}
