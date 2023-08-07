<?php

use Modules\UserTeam\Contracts\Repository\TeamRepositoryContract;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamByTelegramRequest;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamWithDataByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamData;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

uses(Modules\UserTeam\Tests\TestCase::class);

uses()->group('module-team', 'repositories', 'telegram');

beforeEach(function (): void {
    $this->teamEntity = createTeamByTelegram();

    $this->teamRepository = app()->make(TeamRepositoryContract::class);
});

it('exists team by Telegram', function (): void {
    $result = $this->teamRepository->existsByTelegram($this->teamEntity->provider_id);

    expect($result)->toBe(true, message: 'Team byTelegram is not exists');
});

it('find team by Telegram', function (): void {
    $teamId = $this->teamEntity->getKey();

    $teamById = $this->teamRepository->findByTelegram($this->teamEntity->provider_id);

    expect($teamById->getKey())->toBe($teamId, message: 'Team byTelegram is not found');
});

it('create new team by Telegram', function (): void {
    $teamRequest = createTeamByTelegramRequest();

    $teamEntity = $this->teamRepository->createByTelegram($teamRequest);

    expect($teamEntity)->toBeInstanceOf(Team::class);
});

it('create new team with data by Telegram', function (): void {
    $teamRequest = createTeamWithDataByTelegramRequest();

    $teamEntity = $this->teamRepository->createWithDataByTelegram($teamRequest);

    expect($teamEntity)->toBeInstanceOf(Team::class);
});

function createTeamByTelegram(): Team
{
    return Team::factory()->has(TeamData::factory(), 'data')->create(makeTeamByTelegram())->load('data');
}

function makeTeamByTelegram(): array
{
    return Team::factory()->make([
        'provider_id' => -random_int(1000000000000000, 9999999999999999),
        'provider' => TeamProviderEnum::TELEGRAM_BOT,
    ])->toArray();
}

function makeTeamWithDataByTelegram(): array
{
    return array_merge(makeTeamByTelegram(), makeTeamData());
}

function createTeamByTelegramRequest(): CreateTeamByTelegramRequest
{
    return CreateTeamByTelegramRequest::from(makeTeamByTelegram());
}

function createTeamWithDataByTelegramRequest(): CreateTeamWithDataByTelegramRequest
{
    return CreateTeamWithDataByTelegramRequest::from(makeTeamWithDataByTelegram());
}
