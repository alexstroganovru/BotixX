<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Modules\UserTeam\Enums\TeamRoleEnum;

/**
 * @method static owner()
 * @method static admin()
 * @method static moderator()
 * @method static prompt_engineer()
 * @method static user()
 * @method static guest()
 */
trait Roles
{
    public function scopeOwner(Builder $query): Builder
    {
        return $this->participantsByRole($query, role: TeamRoleEnum::OWNER);
    }

    public function scopeAdmin(Builder $query): Builder
    {
        return $this->participantsByRole($query, role: TeamRoleEnum::ADMIN);
    }

    public function scopeModerator(Builder $query): Builder
    {
        return $this->participantsByRole($query, role: TeamRoleEnum::MODERATOR);
    }

    public function scopePromptEngineer(Builder $query): Builder
    {
        return $this->participantsByRole($query, role: TeamRoleEnum::PROMPT_ENGINEER);
    }

    public function scopeUser(Builder $query): Builder
    {
        return $this->participantsByRole($query, role: TeamRoleEnum::USER);
    }

    public function scopeGuest(Builder $query): Builder
    {
        return $this->participantsByRole($query, role: TeamRoleEnum::GUEST);
    }

    private function participantsByRole(Builder $query, TeamRoleEnum $role): Builder
    {
        return $query->where('role', $role);
    }
}
