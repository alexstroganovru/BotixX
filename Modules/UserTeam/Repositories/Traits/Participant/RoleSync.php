<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits\Participant;

use DB;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotSyncStatus;
use Throwable;

trait RoleSync
{
    public function syncRole(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void {
        try {
            DB::transaction(function () use ($team, $entities, $role): void {
                $this->syncRoleToDefaultRole($team, $entities);

                $team->participantList()->whereKey($entities)
                    ->where('role', '!=', $role)
                    ->update(['role' => $role]);
            });
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotSyncStatus();
        }
    }

    public function syncRoleToOwners(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void {
        $this->syncRole($team, $entities, role: TeamParticipantRoleEnum::OWNER);
    }

    public function syncRoleToAdmins(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void {
        $this->syncRole($team, $entities, role: TeamParticipantRoleEnum::ADMIN);
    }

    public function syncRoleToModerators(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void {
        $this->syncRole($team, $entities, role: TeamParticipantRoleEnum::MODERATOR);
    }

    public function syncRoleToPromptEngineers(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void {
        $this->syncRole($team, $entities, role: TeamParticipantRoleEnum::PROMPT_ENGINEER);
    }

    public function syncRoleToUsers(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void {
        $this->syncRole($team, $entities, role: TeamParticipantRoleEnum::USER);
    }

    public function syncRoleToGuests(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void {
        $this->syncRole($team, $entities);
    }

    public function syncRoleToDefaultRole(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void {
        try {
            DB::transaction(static fn () => $team->participantList()->whereKeyNot($entities)
                ->update(['role' => $team->data->default_role]));
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotSyncStatus();
        }
    }
}
