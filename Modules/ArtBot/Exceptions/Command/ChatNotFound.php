<?php

declare(strict_types=1);

namespace Modules\ArtBot\Exceptions\Command;

use Modules\ArtBot\Messages\Alert\Chat\ChatNotFoundAlert;
use Modules\Bot\Contracts\Exception\ToTelegramException;
use Modules\Bot\Exceptions\BotException;

final class ChatNotFound extends BotException implements ToTelegramException
{
    public function getMessageToTelegram(): ChatNotFoundAlert
    {
        return new ChatNotFoundAlert();
    }
}
