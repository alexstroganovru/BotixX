<?php

declare(strict_types=1);

namespace Modules\UserTeam\Repositories\Traits\Participant;

use DB;
use Illuminate\Support\Collection;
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
        array|Collection|User|TeamParticipant $user,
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

        if ($user instanceof Collection) {
            $this->changeRoleByCollection($team, $user, $role);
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

    public function changeRoleByArray(
        Team $team,
        array $users,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void {
        $this->changeRoleByCollection($team, collect($users), $role);
    }

    public function changeRoleToOwnerByArray(Team $team, array $users): void
    {
        $this->changeRoleByArray($team, $users, role: TeamParticipantRoleEnum::OWNER);
    }

    public function changeRoleToAdminByArray(Team $team, array $users): void
    {
        $this->changeRoleByArray($team, $users, role: TeamParticipantRoleEnum::ADMIN);
    }

    public function changeRoleToModeratorByArray(Team $team, array $users): void
    {
        $this->changeRoleByArray($team, $users, role: TeamParticipantRoleEnum::MODERATOR);
    }

    public function changeRoleToPromptEngineerByArray(Team $team, array $users): void
    {
        $this->changeRoleByArray($team, $users, role: TeamParticipantRoleEnum::PROMPT_ENGINEER);
    }

    public function changeRoleToUserByArray(Team $team, array $users): void
    {
        $this->changeRoleByArray($team, $users, role: TeamParticipantRoleEnum::USER);
    }

    public function changeRoleToGuestByArray(Team $team, array $users): void
    {
        $this->changeRoleByArray($team, $users);
    }

    public function changeRoleToDefaultByArray(Team $team, array $users): void
    {
        $this->changeRoleByArray($team, $users, role: $team->data->default_role);
    }

    public function changeRoleByCollection(
        Team $team,
        Collection $users,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void {
        $idList = $users->map(static function (User|TeamParticipant $user): string {
            if ($user instanceof TeamParticipant) {
                return $user->user_id;
            }
            return $user->getKey();
        })->toArray();

        try {
            DB::transaction(static fn () => $team->participantList()
                ->whereIn('user_id', $idList)->update(['role' => $role]));
        } catch (Throwable $e) {
            report($e);
            throw new TeamParticipantNotChangeRole();
        }
    }

    public function changeRoleToOwnerByCollection(Team $team, Collection $users): void
    {
        $this->changeRoleByCollection($team, $users, role: TeamParticipantRoleEnum::OWNER);
    }

    public function changeRoleToAdminByCollection(Team $team, Collection $users): void
    {
        $this->changeRoleByCollection($team, $users, role: TeamParticipantRoleEnum::ADMIN);
    }

    public function changeRoleToModeratorByCollection(Team $team, Collection $users): void
    {
        $this->changeRoleByCollection($team, $users, role: TeamParticipantRoleEnum::MODERATOR);
    }

    public function changeRoleToPromptEngineerByCollection(Team $team, Collection $users): void
    {
        $this->changeRoleByCollection($team, $users, role: TeamParticipantRoleEnum::PROMPT_ENGINEER);
    }

    public function changeRoleToUserByCollection(Team $team, Collection $users): void
    {
        $this->changeRoleByCollection($team, $users, role: TeamParticipantRoleEnum::USER);
    }

    public function changeRoleToGuestByCollection(Team $team, Collection $users): void
    {
        $this->changeRoleByCollection($team, $users);
    }

    public function changeRoleToDefaultByCollection(Team $team, Collection $users): void
    {
        $this->changeRoleByCollection($team, $users, role: $team->data->default_role);
    }
}
