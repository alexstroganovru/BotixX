<?php

use Modules\Bot\Contracts\Repository\BotRepositoryContract;
use Modules\Bot\Data\Model\Bot\AddBotLogRequest;
use Modules\Bot\Data\Model\Bot\CreateBotRequest;
use Modules\Bot\Data\Model\Bot\CreateBotWithDataRequest;
use Modules\Bot\Database\Seeders\BotDatabaseSeeder;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotData;
use Modules\Bot\Entities\Bot\BotLog;

uses(Modules\Bot\Tests\TestCase::class);

uses()->group('module-bot', 'repositories');

beforeEach(function (): void {
    $this->seed(BotDatabaseSeeder::class);
    $this->botEntity = createBot();

    $this->botRepository = app()->make(BotRepositoryContract::class);
});

it('exists bot byId/byEntity/bySlug/byToken', function (): void {
    $existsById = $this->botRepository->existsById($this->botEntity->getKey());
    $existsByEntity = $this->botRepository->existsByEntity($this->botEntity);
    $existsBySlug = $this->botRepository->existsBySlug($this->botEntity->slug);
    $existsByToken = $this->botRepository->existsByToken($this->botEntity->data->token);

    expect($existsById)->toBe(true, message: 'Bot byId is not found')
        ->and($existsByEntity)->toBe(true, message: 'Bot byEntity is not found')
        ->and($existsBySlug)->toBe(true, message: 'Bot bySlug is not found')
        ->and($existsByToken)->toBe(true, message: 'Bot byToken is not found');
});

it('find bot byId/byEntity/bySlug/byToken', function (): void {
    $botId = $this->botEntity->getKey();

    $botById = $this->botRepository->findById($this->botEntity->getKey());
    $botByEntity = $this->botRepository->findByEntity($this->botEntity);
    $botBySlug = $this->botRepository->findBySlug($this->botEntity->slug);
    $botByToken = $this->botRepository->findByToken($this->botEntity->data->token);

    expect($botById->getKey())->toBe($botId, message: 'Bot byId is not found')
        ->and($botByEntity->getKey())->toBe($botId, message: 'Bot byEntity is not found')
        ->and($botBySlug->getKey())->toBe($botId, message: 'Bot bySlug is not found')
        ->and($botByToken->getKey())->toBe($botId, message: 'Bot byToken is not found');
});

it('create new bot', function (): void {
    $botRequest = createBotRequest();

    $botEntity = $this->botRepository->create($botRequest);

    expect($botEntity)->toBeInstanceOf(Bot::class);
});

it('create new bot with data', function (): void {
    $botRequest = createBotWithDataRequest();

    $botEntity = $this->botRepository->createWithData($botRequest);

    expect($botEntity)->toBeInstanceOf(Bot::class);
});

it('add a new log to a bot', function (): void {
    $botLogRequest = addBotLogRequest();

    $botLogEntity = $this->botRepository->addLog($this->botEntity, $botLogRequest);

    expect($botLogEntity)->toBeInstanceOf(BotLog::class);
});

function createBot(): Bot
{
    return Bot::factory()->has(BotData::factory(), 'data')->create(makeBot())->load('data');
}

function makeBot(): array
{
    return Bot::factory()->make()->toArray();
}

function makeBotData(): array
{
    return BotData::factory()->make()->toArray();
}

function makeBotWithData(): array
{
    return array_merge(makeBot(), makeBotData());
}

function makeBotLog(): array
{
    return BotLog::factory()->make()->toArray();
}

function createBotRequest(): CreateBotRequest
{
    return CreateBotRequest::from(makeBot());
}

function createBotWithDataRequest(): CreateBotWithDataRequest
{
    return CreateBotWithDataRequest::from(makeBotWithData());
}

function addBotLogRequest(): AddBotLogRequest
{
    return AddBotLogRequest::from(makeBotLog());
}
