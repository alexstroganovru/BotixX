<?php

use Modules\User\Contracts\Repository\UserRepositoryContract;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-user', 'repositories');

beforeEach(function (): void {
    $this->userEntity = createUser();

    $this->teams = [
        createTeamWithParticipant($this->userEntity, role: TeamParticipantRoleEnum::OWNER),
        createTeamWithParticipant($this->userEntity, role: TeamParticipantRoleEnum::OWNER),
        createTeamWithParticipant($this->userEntity, role: TeamParticipantRoleEnum::ADMIN),
        createTeamWithParticipant($this->userEntity, role: TeamParticipantRoleEnum::USER),
        createTeamWithParticipant($this->userEntity, role: TeamParticipantRoleEnum::USER),
        createTeamWithParticipant($this->userEntity, role: TeamParticipantRoleEnum::OWNER),
    ];

    $this->userRepository = app()->make(UserRepositoryContract::class);
});

it('find own team byId/bySlug/byIndex/byEntity', function (): void {
    $teamById = $this->userRepository->team()->findOwnById($this->userEntity, $this->teams[0]->getKey());
    $teamByEntity = $this->userRepository->team()->findOwnByEntity($this->userEntity, $this->teams[1]);
    $teamBySlug = $this->userRepository->team()->findOwnBySlug($this->userEntity, $this->teams[0]->getSlug());
    $teamByIndex = $this->userRepository->team()->findOwnByIndex($this->userEntity, teamIndex: 2);

    expect($teamById->getKey())->toBe($this->teams[0]->getKey(), message: 'Team byId is not found')
        ->and($teamByEntity->getKey())->toBe($this->teams[1]->getKey(), message: 'Team byEntity is not found')
        ->and($teamBySlug->getKey())->toBe($this->teams[0]->getKey(), message: 'Team bySlug is not found')
        ->and($teamByIndex->getKey())->toBe($this->teams[5]->getKey(), message: 'Team byIndex is not found');
});

it('get all own team', function (): void {
    $listOwnTeam = $this->userRepository->team()->getOwnList($this->userEntity);

    expect($listOwnTeam)->toHaveCount(3);
});
