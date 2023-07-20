<?php

use Modules\UserTeam\Contracts\Data\CreateTeamRequestContract;
use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Data\Team\CreateTeamRequest;
use Modules\UserTeam\Entities\Team;

uses(Modules\UserTeam\Tests\TestCase::class);

uses()->group('module-team', 'repositories');

beforeEach(function (): void {
    $this->teamEntity = createTeam();

    $this->teamRepository = app()->make(TeamRepositoryContract::class);
});

it('find team byId/byEntity', function (): void {
    $teamId = $this->teamEntity->getKey();

    $teamById = $this->teamRepository->findById($this->teamEntity->getKey());
    $teamByEntity = $this->teamRepository->findByEntity($this->teamEntity);

    expect($teamById->getKey())->toBe($teamId, message: 'Team byId is not found')
        ->and($teamByEntity->getKey())->toBe($teamId, message: 'Team byEntity is not found');
});

it('create new team', function (): void {
    $teamRequest = createTeamRequest();

    $teamEntity = $this->teamRepository->create($teamRequest);

    expect($teamEntity)->toBeInstanceOf(Team::class);
});

function createTeam(): Team
{
    return Team::factory()->create(makeTeam());
}
function makeTeam(): array
{
    return Team::factory()->make()->toArray();
}

function createTeamRequest(): CreateTeamRequestContract
{
    return CreateTeamRequest::from(makeTeam());
}
