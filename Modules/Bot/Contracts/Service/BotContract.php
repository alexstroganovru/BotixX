<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Telegram\Bot\Objects\Update;

interface BotContract
{
    public function commandHandler(Update $data): BotCommandHandlerContract;

    public function webhook(): BotWebhookContract;
}
