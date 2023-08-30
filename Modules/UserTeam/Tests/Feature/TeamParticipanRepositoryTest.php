<?php

use Modules\User\Entities\User\User;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamData;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantStatusEnum;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantUserAlreadyAttach;

uses(Modules\UserTeam\Tests\TestCase::class);

uses()->group('module-team', 'repositories');

beforeEach(function (): void {
    $this->user = createUser();
    $this->teamEntity = createTeamWithParticipant($this->user);

    $this->teamParticipanRepository = app()->make(TeamRepositoryContract::class)->participant();
});

it('exists team participant User\Participant byId/byEntity', function (): void {
    $participant = $this->teamEntity->participant;
    $user = $participant->user;

    $existsByUserEntity = $this->teamParticipanRepository->existsByUserEntity($this->teamEntity, $user);
    $existsByUserId = $this->teamParticipanRepository->existsByUserId($this->teamEntity, $user->getKey());

    $existsByParticipantEntity = $this->teamParticipanRepository
        ->existsByParticipantEntity($this->teamEntity, $participant);
    $existsByParticipantId = $this->teamParticipanRepository
        ->existsByParticipantId($this->teamEntity, $participant->getKey());

    expect($existsByUserEntity)->toBe(true, message: 'Team is not exists by User Entity')
        ->and($existsByUserId)->toBe(true, message: 'Team is not exists by User Id')
        ->and($existsByParticipantEntity)->toBe(true, message: 'Team is not exists by Participant Entity')
        ->and($existsByParticipantId)->toBe(true, message: 'Team is not exists by Participant Id');
});

it('find team participant User\Participant byId/byEntity', function (): void {
    $participant = $this->teamEntity->participant;
    $user = $participant->user;

    $teamParticipant = $participant->getKey();

    $teamParticipantById = $this->teamParticipanRepository
        ->findByParticipantId($this->teamEntity, $participant->getKey());
    $teamParticipantByEntity = $this->teamParticipanRepository
        ->findByParticipantEntity($this->teamEntity, $participant);

    $teamUserById = $this->teamParticipanRepository
        ->findByUserId($this->teamEntity, $user->getKey());
    $teamUserByEntity = $this->teamParticipanRepository
        ->findByUserEntity($this->teamEntity, $user);

    expect($teamParticipantById->getKey())->toBe($teamParticipant, message: 'Team Participant byId is not found')
        ->and($teamParticipantByEntity->getKey())->toBe($teamParticipant, 'Team Participant byEntity is not found')
        ->and($teamUserById->getKey())->toBe($teamParticipant, message: 'Team User byId is not found')
        ->and($teamUserByEntity->getKey())->toBe($teamParticipant, message: 'Team User byEntity is not found');
});

it('get team participants by Role array\Collection', function (): void {
    // TODO: make test for getByRole() method in TeamParticipantRepository
})->skip();

it('successfully change all team participant statuses', function (): void {
    $participant = createTeamWithParticipant($this->user)->participant;

    $this->teamParticipanRepository->changeStatusToMuted($participant);
    expect($participant->status)->toBe(TeamParticipantStatusEnum::MUTED);

    $this->teamParticipanRepository->changeStatusToDemoted($participant);
    expect($participant->status)->toBe(TeamParticipantStatusEnum::DEMOTED);

    $this->teamParticipanRepository->changeStatusToBanned($participant);
    expect($participant->status)->toBe(TeamParticipantStatusEnum::BANNED);

    $this->teamParticipanRepository->changeStatusToRemoved($participant);
    expect($participant->status)->toBe(TeamParticipantStatusEnum::REMOVED);
});

it('successfully change all team participant roles', function (): void {
    $user = $this->user;
    $team = createTeamWithParticipant($user);
    $participant = $team->participant;

    $this->teamParticipanRepository->changeRoleToGuestByUser($team, $user);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::GUEST);

    $this->teamParticipanRepository->changeRoleToUserByUser($team, $user);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::USER);

    $this->teamParticipanRepository->changeRoleToPromptEngineerByUser($team, $user);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::PROMPT_ENGINEER);

    $this->teamParticipanRepository->changeRoleToModeratorByUser($team, $user);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::MODERATOR);

    $this->teamParticipanRepository->changeRoleToAdminByUser($team, $user);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::ADMIN);

    $this->teamParticipanRepository->changeRoleToOwnerByUser($team, $user);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::OWNER);

    $this->teamParticipanRepository->changeRoleToGuestByParticipant($team, $participant);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::GUEST);

    $this->teamParticipanRepository->changeRoleToUserByParticipant($team, $participant);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::USER);

    $this->teamParticipanRepository->changeRoleToPromptEngineerByParticipant($team, $participant);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::PROMPT_ENGINEER);

    $this->teamParticipanRepository->changeRoleToModeratorByParticipant($team, $participant);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::MODERATOR);

    $this->teamParticipanRepository->changeRoleToAdminByParticipant($team, $participant);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::ADMIN);

    $this->teamParticipanRepository->changeRoleToOwnerByParticipant($team, $participant);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::OWNER);

    $this->teamParticipanRepository->changeRoleToGuestByArray($team, [$user]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::GUEST);

    $this->teamParticipanRepository->changeRoleToUserByArray($team, [$user]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::USER);

    $this->teamParticipanRepository->changeRoleToPromptEngineerByArray($team, [$user]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::PROMPT_ENGINEER);

    $this->teamParticipanRepository->changeRoleToModeratorByArray($team, [$user]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::MODERATOR);

    $this->teamParticipanRepository->changeRoleToAdminByArray($team, [$user]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::ADMIN);

    $this->teamParticipanRepository->changeRoleToOwnerByArray($team, [$user]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::OWNER);

    $this->teamParticipanRepository->changeRoleToGuestByArray($team, [$participant]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::GUEST);

    $this->teamParticipanRepository->changeRoleToUserByArray($team, [$participant]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::USER);

    $this->teamParticipanRepository->changeRoleToPromptEngineerByArray($team, [$participant]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::PROMPT_ENGINEER);

    $this->teamParticipanRepository->changeRoleToModeratorByArray($team, [$participant]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::MODERATOR);

    $this->teamParticipanRepository->changeRoleToAdminByArray($team, [$participant]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::ADMIN);

    $this->teamParticipanRepository->changeRoleToOwnerByArray($team, [$participant]);
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::OWNER);

    $this->teamParticipanRepository->changeRoleToGuestByCollection($team, collect([$user]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::GUEST);

    $this->teamParticipanRepository->changeRoleToUserByCollection($team, collect([$user]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::USER);

    $this->teamParticipanRepository->changeRoleToPromptEngineerByCollection($team, collect([$user]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::PROMPT_ENGINEER);

    $this->teamParticipanRepository->changeRoleToModeratorByCollection($team, collect([$user]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::MODERATOR);

    $this->teamParticipanRepository->changeRoleToAdminByCollection($team, collect([$user]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::ADMIN);

    $this->teamParticipanRepository->changeRoleToOwnerByCollection($team, collect([$user]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::OWNER);

    $this->teamParticipanRepository->changeRoleToGuestByCollection($team, collect([$participant]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::GUEST);

    $this->teamParticipanRepository->changeRoleToUserByCollection($team, collect([$participant]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::USER);

    $this->teamParticipanRepository->changeRoleToPromptEngineerByCollection($team, collect([$participant]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::PROMPT_ENGINEER);

    $this->teamParticipanRepository->changeRoleToModeratorByCollection($team, collect([$participant]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::MODERATOR);

    $this->teamParticipanRepository->changeRoleToAdminByCollection($team, collect([$participant]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::ADMIN);

    $this->teamParticipanRepository->changeRoleToOwnerByCollection($team, collect([$participant]));
    expect($participant->fresh()->role)->toBe(TeamParticipantRoleEnum::OWNER);
});

it('Attach a new user to the team', function (): void {
    $team = createTeam();

    $participant = $this->teamParticipanRepository->attachUser($team, $this->user);

    expect($participant)->toBeInstanceOf(TeamParticipant::class)
        ->and($participant->user->getKey())->toBe($this->user->getKey());
});

it('Not Re-Attach user to the team', function (): void {
    $team = createTeamWithParticipant($this->user);
    $this->teamParticipanRepository->attachUser($team, $team->participant->user);
})->throws(TeamParticipantUserAlreadyAttach::class);

it('Detach the user to the team', function (): void {
    $team = createTeamWithParticipant($this->user);

    $this->teamParticipanRepository->detachUser($team, $this->user);

    expect($team->participantList)->toBeEmpty();
});

function createTeamWithParticipant(User $user = null, TeamParticipantRoleEnum $role = null): Team
{
    $team = Team::factory()->has(TeamData::factory(), 'data')->create(makeTeam());

    if ($user !== null) {
        $roles = TeamParticipantRoleEnum::cases();
        $team->participant()->create([
            'role' => $role ?? $roles[array_rand($roles)],
            'user_id' => $user->getKey(),
        ]);
    }

    $team->load('data', 'participant');

    return $team;
}

/*
function makeTeam(): array
{
    return Team::factory()->make()->toArray();
}

function makeTeamData(): array
{
    return TeamData::factory()->make()->toArray();
}

function makeTeamWithData(): array
{
    return array_merge(makeTeam(), makeTeamData());
}

function makeTeamLog(): array
{
    return TeamLog::factory()->make()->toArray();
}

function createTeamRequest(): CreateTeamRequest
{
    return CreateTeamRequest::from(makeTeam());
}

function createTeamWithDataRequest(): CreateTeamWithDataRequest
{
    return CreateTeamWithDataRequest::from(makeTeamWithData());
}

function addTeamLogRequest(): AddTeamLogRequest
{
    return AddTeamLogRequest::from(makeTeamLog());
}
*/
