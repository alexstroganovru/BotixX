<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Traits;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\UserTeam\Enums\TeamRoleEnum;

trait Roles
{
    public function scopeOwner(): HasMany
    {
        return $this->participantsByRole(role: TeamRoleEnum::OWNER);
    }

    public function scopeAdmin(): HasMany
    {
        return $this->participantsByRole(role: TeamRoleEnum::ADMIN);
    }

    public function scopeModerator(): HasMany
    {
        return $this->participantsByRole(role: TeamRoleEnum::MODERATOR);
    }

    public function scopePromptEngineer(): HasMany
    {
        return $this->participantsByRole(role: TeamRoleEnum::PROMPT_ENGINEER);
    }

    public function scopeUser(): HasMany
    {
        return $this->participantsByRole(role: TeamRoleEnum::USER);
    }

    public function scopeGuest(): HasMany
    {
        return $this->participantsByRole(role: TeamRoleEnum::GUEST);
    }

    private function participantsByRole(TeamRoleEnum $role): HasMany
    {
        return $this->participants()->where('role', $role);
    }
}
