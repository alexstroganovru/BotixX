<?php

declare(strict_types=1);

namespace Modules\ArtBot\Exceptions\Command\Chats;

use Modules\ArtBot\Messages\Alert\Chat\ChatListEmptyAlert;
use Modules\Bot\Contracts\Exception\ToTelegramException;
use Modules\Bot\Exceptions\BotException;

final class ChatsListIsEmpty extends BotException implements ToTelegramException
{
    public function getMessageToTelegram(): ChatListEmptyAlert
    {
        return new ChatListEmptyAlert();
    }
}
