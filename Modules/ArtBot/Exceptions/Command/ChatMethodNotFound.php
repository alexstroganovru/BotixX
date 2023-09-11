<?php

declare(strict_types=1);

namespace Modules\ArtBot\Exceptions\Command;

use Modules\Bot\Contracts\Exception\ToTelegramException;
use Modules\Bot\Exceptions\BotException;
use Modules\Bot\Messages\Alert\MethodNotFoundAlert;

final class ChatMethodNotFound extends BotException implements ToTelegramException
{
    public function getMessageToTelegram(): MethodNotFoundAlert
    {
        return new MethodNotFoundAlert();
    }
}
