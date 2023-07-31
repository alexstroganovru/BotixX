<?php

use Modules\ArtBot\Database\Seeders\ArtBotDatabaseSeeder;
use Modules\Bot\Entities\Bot\Bot;

uses(Modules\Bot\Tests\TestCase::class);

uses()->group('module-bot', 'artbot', 'bot-webhook');

beforeEach(function (): void {
    $this->seed(ArtBotDatabaseSeeder::class);

    $this->artbot = Bot::artbot()->with('data')->first();
});

it('Check ArtBot telegram webhook', function (): void {
    $this->post($this->artbot->config->webhook_url)
        ->assertSuccessful()->assertContent('ok');
});
