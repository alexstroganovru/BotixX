<?php

use Modules\Bot\Services\BotManager;

uses(Modules\User\Tests\TestCase::class);

uses()->group('module-bot', 'services');

beforeEach(function (): void {
    $this->botEntity = createBot();

    $this->botService = BotManager::bot($this->botEntity);
});
