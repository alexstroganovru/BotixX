<?php

use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Data\Team\AddTeamLogRequest;
use Modules\UserTeam\Data\Team\CreateTeamRequest;
use Modules\UserTeam\Data\Team\CreateTeamWithDataRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamData;
use Modules\UserTeam\Entities\Team\TeamLog;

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

it('create new team with data', function (): void {
    $teamRequest = createTeamWithDataRequest();

    $teamEntity = $this->teamRepository->createWithData($teamRequest);

    expect($teamEntity)->toBeInstanceOf(Team::class);
});

it('add a new log to a team', function (): void {
    $teamLogRequest = addTeamLogRequest();

    $teamLogEntity = $this->teamRepository->addLog($this->teamEntity, $teamLogRequest);

    expect($teamLogEntity)->toBeInstanceOf(TeamLog::class);
});

function createTeam(): Team
{
    return Team::factory()->has(TeamData::factory(), 'data')->create(makeTeam())->load('data');
}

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
