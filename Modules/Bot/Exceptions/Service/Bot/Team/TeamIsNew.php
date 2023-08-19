<?php

declare(strict_types=1);

namespace Modules\Bot\Exceptions\Service\Bot\Team;

use Modules\Bot\Contracts\Exception\ToTelegramException;
use Modules\Bot\Exceptions\BotException;
use Modules\Bot\Messages\Alert\Team\InitNewTeamAlert;

final class TeamIsNew extends BotException implements ToTelegramException
{
    public function getMessageToTelegram(): InitNewTeamAlert
    {
        return new InitNewTeamAlert();
    }
}
