<?php

declare(strict_types=1);

namespace Modules\UserTeam\Contracts\Repository;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

interface TeamParticipantRepositoryContract
{
    public function existsBy(Team $team, string|User|TeamParticipant $user): bool;

    public function existsByUser(Team $team, string|User $user): bool;

    public function existsByUserId(Team $team, string $userId): bool;

    public function existsByUserEntity(Team $team, User $user): bool;

    public function existsByParticipant(Team $team, string|TeamParticipant $participant): bool;

    public function existsByParticipantId(Team $team, string $participantId): bool;

    public function existsByParticipantEntity(Team $team, TeamParticipant $participant): bool;

    public function findBy(Team $team, string|User|TeamParticipant $user): TeamParticipant;

    public function findByUserId(Team $team, string $userId): TeamParticipant;

    public function findByUserEntity(Team $team, User $user): TeamParticipant;

    public function findByParticipantId(Team $team, string $participantId): TeamParticipant;

    public function findByParticipantEntity(Team $team, TeamParticipant $participant): TeamParticipant;

    public function getByRole(Team $team, string|array|Collection|TeamParticipantRoleEnum $role): Collection;

    public function getByRoleString(Team $team, string $role): Collection;

    public function getByRoleEnum(Team $team, TeamParticipantRoleEnum $role): Collection;

    public function getByRoleArray(Team $team, array $roles): Collection;

    public function getByRoleCollection(Team $team, Collection $roles): Collection;

    public function attachUser(Team $team, User $user): TeamParticipant;

    public function detachUser(Team $team, User $user): void;

    public function changeRoleBy(
        Team $team,
        array|Collection|User|TeamParticipant $user,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void;

    public function changeRoleByUser(
        Team $team,
        User $user,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void;

    public function changeRoleToOwnerByUser(Team $team, User $user): void;

    public function changeRoleToAdminByUser(Team $team, User $user): void;

    public function changeRoleToModeratorByUser(Team $team, User $user): void;

    public function changeRoleToPromptEngineerByUser(Team $team, User $user): void;

    public function changeRoleToUserByUser(Team $team, User $user): void;

    public function changeRoleToGuestByUser(Team $team, User $user): void;

    public function changeRoleToDefaultByUser(Team $team, User $user): void;

    public function changeRoleByParticipant(
        Team $team,
        TeamParticipant $participant,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void;

    public function changeRoleToOwnerByParticipant(Team $team, TeamParticipant $participant): void;

    public function changeRoleToAdminByParticipant(Team $team, TeamParticipant $participant): void;

    public function changeRoleToModeratorByParticipant(Team $team, TeamParticipant $participant): void;

    public function changeRoleToPromptEngineerByParticipant(Team $team, TeamParticipant $participant): void;

    public function changeRoleToUserByParticipant(Team $team, TeamParticipant $participant): void;

    public function changeRoleToGuestByParticipant(Team $team, TeamParticipant $participant): void;

    public function changeRoleToDefaultByParticipant(Team $team, TeamParticipant $participant): void;

    public function changeRoleByArray(
        Team $team,
        array $users,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void;

    public function changeRoleToOwnerByArray(Team $team, array $users): void;

    public function changeRoleToAdminByArray(Team $team, array $users): void;

    public function changeRoleToModeratorByArray(Team $team, array $users): void;

    public function changeRoleToPromptEngineerByArray(Team $team, array $users): void;

    public function changeRoleToUserByArray(Team $team, array $users): void;

    public function changeRoleToGuestByArray(Team $team, array $users): void;

    public function changeRoleToDefaultByArray(Team $team, array $users): void;

    public function changeRoleByCollection(
        Team $team,
        Collection $users,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void;

    public function changeRoleToOwnerByCollection(Team $team, Collection $users): void;

    public function changeRoleToAdminByCollection(Team $team, Collection $users): void;

    public function changeRoleToModeratorByCollection(Team $team, Collection $users): void;

    public function changeRoleToPromptEngineerByCollection(Team $team, Collection $users): void;

    public function changeRoleToUserByCollection(Team $team, Collection $users): void;

    public function changeRoleToGuestByCollection(Team $team, Collection $users): void;

    public function changeRoleToDefaultByCollection(Team $team, Collection $users): void;

    public function syncRole(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
        TeamParticipantRoleEnum $role = TeamParticipantRoleEnum::GUEST,
    ): void;

    public function syncRoleToOwners(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void;

    public function syncRoleToAdmins(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void;

    public function syncRoleToModerators(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void;

    public function syncRoleToPromptEngineers(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void;

    public function syncRoleToUsers(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void;

    public function syncRoleToGuests(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void;

    public function syncRoleToDefaultRole(
        Team $team,
        string|array|Arrayable|Collection|TeamParticipant $entities,
    ): void;
}
