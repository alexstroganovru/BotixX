<?php

declare(strict_types=1);

namespace Modules\User\Repositories;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Collection;
use Modules\User\Contracts\Repository\UserTeamRepositoryContract;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\Team\UserOwnTeamNotFound;
use Modules\UserTeam\Entities\Team\Team;

final readonly class UserTeamRepository extends BaseRepository implements UserTeamRepositoryContract
{
    public function getOwnList(User $user): Collection
    {
        return $this->queryOwnTeam($user)->oldest()->get();
    }

    public function findOwnBy(User $user, int|string|Team $team): Team
    {
        if ($team instanceof Team) {
            return $this->findOwnByEntity($user, $team);
        }

        if (is_numeric($team)) {
            return $this->findOwnByIndex($user, (int) $team);
        }

        if (isUuid($team)) {
            return $this->findOwnById($user, $team);
        }

        return $this->findOwnBySlug($user, $team);
    }

    public function findOwnById(User $user, string $teamId): Team
    {
        return $this->queryOwnTeam($user)->latest()
            ->findOr($teamId, static fn () => throw new UserOwnTeamNotFound());
    }

    public function findOwnByEntity(User $user, Team $team): Team
    {
        return $this->findOwnById($user, $team->getKey());
    }

    public function findOwnBySlug(User $user, string $teamSlug): Team
    {
        return $this->queryOwnTeam($user)->latest()->where('slug', $teamSlug)
            ->firstOr(static fn () => throw new UserOwnTeamNotFound());
    }

    public function findOwnByIndex(User $user, int $teamIndex = 0): Team
    {
        return $this->queryOwnTeam($user)->oldest()->offset($teamIndex)
            ->firstOr(static fn () => throw new UserOwnTeamNotFound());
    }

    private function queryOwnTeam(User $user): HasManyThrough
    {
        return $user->ownTeamList()->with('data');
    }
}
