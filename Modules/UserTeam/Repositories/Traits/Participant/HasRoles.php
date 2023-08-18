<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits\Participant;

use Illuminate\Support\Collection;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

trait HasRoles
{
    use RoleChange;
    use RoleSync;

    public function getByRole(Team $team, string|array|Collection|TeamParticipantRoleEnum $role): Collection
    {
        if (is_string($role)) {
            return $this->getByRoleString($team, $role);
        }

        if ($role instanceof TeamParticipantRoleEnum) {
            return $this->getByRoleEnum($team, $role);
        }

        if (is_array($role)) {
            return $this->getByRoleArray($team, $role);
        }

        if ($role instanceof Collection) {
            return $this->getByRoleCollection($team, $role);
        }

        return collect();
    }

    public function getByRoleString(Team $team, string $role): Collection
    {
        return $this->getByRoleEnum($team, TeamParticipantRoleEnum::fromSlug($role));
    }

    public function getByRoleEnum(Team $team, TeamParticipantRoleEnum $role): Collection
    {
        return $team->participantList()->where('role', $role)->get();
    }

    public function getByRoleArray(Team $team, array $roles): Collection
    {
        return $this->getByRoleCollection($team, collect($roles));
    }

    public function getByRoleCollection(Team $team, Collection $roles): Collection
    {
        $roles = $roles->map(static fn (string|TeamParticipantRoleEnum $role): int => (
            is_string($role) ? TeamParticipantRoleEnum::fromSlug($role) : $role
        )->value);

        return $team->participantList()->whereIn('role', $roles->toArray())->get();
    }
}
