<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Alert\Bot;

use Modules\Bot\Messages\AbstractAlertMessage;

class ArtBotParticipantNotInitializeAlert extends AbstractAlertMessage
{
    public function __construct(
        public string $text = 'bot.user.alert.notInitBot',
    ) {
    }
}
