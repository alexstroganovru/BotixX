<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram\Action;

use Modules\Bot\Contracts\Service\Provider\Action\BotCommandsActionContract;
use Modules\Bot\Services\Provider\Telegram\Traits\TelegramAction;

final readonly class TelegramCommandsAction implements BotCommandsActionContract
{
    use TelegramAction;

    public function getMenuCommands(): array
    {
        return $this->client->getMyCommands();
    }
}
