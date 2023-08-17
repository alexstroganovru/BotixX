<?php

use Illuminate\Support\Facades\Queue;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Jobs\AddLogToBot;
use Modules\BotixxBot\Database\Seeders\BotixxBotDatabaseSeeder;

uses(Modules\Bot\Tests\TestCase::class);

uses()->group('module-bot', 'botixx', 'bot-webhook');

beforeEach(function (): void {
    $this->seed(BotixxBotDatabaseSeeder::class);

    $this->botixx = Bot::botixx()->with('data')->first();
});

it('Check BotixX telegram webhook', function (): void {
    Queue::fake();

    $this->post($this->botixx->config->webhook_url)
        ->assertSuccessful()->assertContent('ok');

    Queue::assertPushed(AddLogToBot::class);
});
