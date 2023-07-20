<?php

use Modules\Bot\Repositories\BotRepository;

uses(Modules\Bot\Tests\TestCase::class);

uses()->group('module-bot', 'bot-webhook');

beforeEach(function (): void {
    $this->allBots = getAllTelegramBots();
});

it('Check work all telegram bot webhook\'s', fn () => collect($this->allBots)->each(
    fn ($botInfo) => $this->post($botInfo->webhook_url)
        ->assertSuccessful()->assertContent('ok')
));

function getAllTelegramBots(): array
{
    return BotRepository::getAllBotConfig();
}
