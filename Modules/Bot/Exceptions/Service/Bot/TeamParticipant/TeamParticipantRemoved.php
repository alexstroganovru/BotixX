<?php

declare(strict_types=1);

namespace Modules\Bot\Exceptions\Service\Bot\TeamParticipant;

use Modules\Bot\Contracts\Exception\ToTelegramException;
use Modules\Bot\Exceptions\BotException;
use Modules\Bot\Messages\Base\Default\DefaultMessage;

final class TeamParticipantRemoved extends BotException implements ToTelegramException
{
    public function getMessageToTelegram(): DefaultMessage
    {
        return new DefaultMessage(text: 'bot.chat.member.removed');
    }
}
