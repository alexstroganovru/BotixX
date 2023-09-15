<?php

declare(strict_types=1);

namespace Modules\ArtBot\Exceptions\Command;

use Modules\ArtBot\Messages\Alert\Chat\ChatMemberNotOwnerAlert;
use Modules\Bot\Contracts\Exception\ToTelegramException;
use Modules\Bot\Exceptions\BotException;

final class ChatMemberNotOwner extends BotException implements ToTelegramException
{
    public function getMessageToTelegram(): ChatMemberNotOwnerAlert
    {
        return new ChatMemberNotOwnerAlert();
    }
}
