<?php

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotData;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\BotManager;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-bot', 'artbot', 'services');

beforeEach(function (): void {
    $this->botEntity = createArtBot();
    $this->botService = BotManager::bot($this->botEntity);
});

function createArtBot(): Bot
{
    return Bot::factory()->has(BotData::factory(), 'data')->create([
        'type' => BotTypeEnum::ART_BOT,
        'provider' => BotProviderEnum::TELEGRAM,
    ])->load('data');
}
