<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Repository;

use Illuminate\Support\Collection;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;

interface UserTeamRepositoryContract
{
    public function findOwnBy(User $user, int|string|Team $team): Team;

    public function findOwnById(User $user, string $teamId): Team;

    public function findOwnByEntity(User $user, Team $team): Team;

    public function findOwnBySlug(User $user, string $teamSlug): Team;

    public function findOwnByIndex(User $user, int $teamIndex): Team;

    public function getOwnList(User $user): Collection;
}
