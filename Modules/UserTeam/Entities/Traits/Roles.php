<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

/**
 * @method static getRole(): TeamParticipantRoleEnum
 * @method static byRole(TeamParticipantRoleEnum $role)
 * @method static owner()
 * @method static admin()
 * @method static moderator()
 * @method static promptEngineer()
 * @method static base_user()
 * @method static guest()
 */
trait Roles
{
    public function getRole(): TeamParticipantRoleEnum
    {
        return $this->role;
    }

    public function scopeByRole(Builder $query, TeamParticipantRoleEnum $role): Builder
    {
        return $query->where('role', $role);
    }

    public function scopeOwner(Builder $query): Builder
    {
        return $this->scopeByRole($query, role: TeamParticipantRoleEnum::OWNER);
    }

    public function scopeAdmin(Builder $query): Builder
    {
        return $this->scopeByRole($query, role: TeamParticipantRoleEnum::ADMIN);
    }

    public function scopeModerator(Builder $query): Builder
    {
        return $this->scopeByRole($query, role: TeamParticipantRoleEnum::MODERATOR);
    }

    public function scopePromptEngineer(Builder $query): Builder
    {
        return $this->scopeByRole($query, role: TeamParticipantRoleEnum::PROMPT_ENGINEER);
    }

    public function scopeBaseUser(Builder $query): Builder
    {
        return $this->scopeByRole($query, role: TeamParticipantRoleEnum::USER);
    }

    public function scopeGuest(Builder $query): Builder
    {
        return $this->scopeByRole($query, role: TeamParticipantRoleEnum::GUEST);
    }

    public function isByRole(TeamParticipantRoleEnum $role): bool
    {
        return $this->getRole() === $role;
    }

    public function isOwner(): bool
    {
        return $this->isByRole(role: TeamParticipantRoleEnum::OWNER);
    }

    public function isAdmin(): bool
    {
        return $this->isByRole(role: TeamParticipantRoleEnum::ADMIN);
    }

    public function isModerator(): bool
    {
        return $this->isByRole(role: TeamParticipantRoleEnum::MODERATOR);
    }

    public function isPromptEngineer(): bool
    {
        return $this->isByRole(role: TeamParticipantRoleEnum::PROMPT_ENGINEER);
    }

    public function isBaseUser(): bool
    {
        return $this->isByRole(role: TeamParticipantRoleEnum::USER);
    }

    public function isGuest(): bool
    {
        return $this->isByRole(role: TeamParticipantRoleEnum::GUEST);
    }
}
