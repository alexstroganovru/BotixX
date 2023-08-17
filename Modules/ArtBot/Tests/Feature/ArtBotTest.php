<?php

use Illuminate\Support\Facades\Queue;
use Modules\ArtBot\Database\Seeders\ArtBotDatabaseSeeder;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Jobs\AddLogToBot;

uses(Modules\Bot\Tests\TestCase::class);

uses()->group('module-bot', 'artbot', 'bot-webhook');

beforeEach(function (): void {
    $this->seed(ArtBotDatabaseSeeder::class);

    $this->artbot = Bot::artbot()->with('data')->first();
});

it('Check ArtBot telegram webhook', function (): void {
    Queue::fake();

    $this->post($this->artbot->config->webhook_url)
        ->assertSuccessful()->assertContent('ok');

    Queue::assertPushed(AddLogToBot::class);
});
