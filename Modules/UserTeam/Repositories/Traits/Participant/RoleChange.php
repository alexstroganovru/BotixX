<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits\Participant;

use DB;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotChangeRole;
use Throwable;

trait RoleChange
{
    public function changeRoleBy(
        Team $team,
        User|TeamParticipant $user,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void {
        if ($user instanceof User) {
            $this->changeRoleByUser($team, $user, $role);
            return;
        }

        if ($user instanceof TeamParticipant) {
            $this->changeRoleByParticipant($team, $user, $role);
            return;
        }

        throw new TeamParticipantNotChangeRole();
    }

    public function changeRoleByUser(
        Team $team,
        User $user,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void {
        try {
            DB::transaction(fn () => $this->findByUserEntity($team, $user)->update(['role' => $role]));
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotChangeRole();
        }
    }

    public function changeRoleToOwnerByUser(Team $team, User $user): void
    {
        $this->changeRoleByUser($team, $user, role: TeamParticipantRoleEnum::OWNER);
    }

    public function changeRoleToAdminByUser(Team $team, User $user): void
    {
        $this->changeRoleByUser($team, $user, role: TeamParticipantRoleEnum::ADMIN);
    }

    public function changeRoleToModeratorByUser(Team $team, User $user): void
    {
        $this->changeRoleByUser($team, $user, role: TeamParticipantRoleEnum::MODERATOR);
    }

    public function changeRoleToPromptEngineerByUser(Team $team, User $user): void
    {
        $this->changeRoleByUser($team, $user, role: TeamParticipantRoleEnum::PROMPT_ENGINEER);
    }

    public function changeRoleToUserByUser(Team $team, User $user): void
    {
        $this->changeRoleByUser($team, $user, role: TeamParticipantRoleEnum::USER);
    }

    public function changeRoleToGuestByUser(Team $team, User $user): void
    {
        $this->changeRoleByUser($team, $user);
    }

    public function changeRoleToDefaultByUser(Team $team, User $user): void
    {
        $this->changeRoleByUser($team, $user, role: $team->data->default_role);
    }

    public function changeRoleByParticipant(
        Team $team,
        TeamParticipant $participant,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void {
        try {
            DB::transaction(fn () => $this->findByParticipantEntity($team, $participant)->update(['role' => $role]));
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotChangeRole();
        }
    }

    public function changeRoleToOwnerByParticipant(Team $team, TeamParticipant $participant): void
    {
        $this->changeRoleByParticipant($team, $participant, role: TeamParticipantRoleEnum::OWNER);
    }

    public function changeRoleToAdminByParticipant(Team $team, TeamParticipant $participant): void
    {
        $this->changeRoleByParticipant($team, $participant, role: TeamParticipantRoleEnum::ADMIN);
    }

    public function changeRoleToModeratorByParticipant(Team $team, TeamParticipant $participant): void
    {
        $this->changeRoleByParticipant($team, $participant, role: TeamParticipantRoleEnum::MODERATOR);
    }

    public function changeRoleToPromptEngineerByParticipant(Team $team, TeamParticipant $participant): void
    {
        $this->changeRoleByParticipant($team, $participant, role: TeamParticipantRoleEnum::PROMPT_ENGINEER);
    }

    public function changeRoleToUserByParticipant(Team $team, TeamParticipant $participant): void
    {
        $this->changeRoleByParticipant($team, $participant, role: TeamParticipantRoleEnum::USER);
    }

    public function changeRoleToGuestByParticipant(Team $team, TeamParticipant $participant): void
    {
        $this->changeRoleByParticipant($team, $participant);
    }

    public function changeRoleToDefaultByParticipant(Team $team, TeamParticipant $participant): void
    {
        $this->changeRoleByParticipant($team, $participant, role: $team->data->default_role);
    }
}
