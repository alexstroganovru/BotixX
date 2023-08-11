<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Entities\Bot\Bot;
use Telegram\Bot\Objects\Update;

interface BotContract
{
    public function getBotEntity(): Bot;

    // ---

    public function actions(): BotActionsContract;

    public function processHandler(): BotProcessHandlerContract;

    public function commandHandler(Update $data): BotCommandHandlerContract;

    public function webhook(): BotWebhookContract;
}
