<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Alert\Team;

use Modules\Bot\Messages\AbstractAlertMessage;

class TeamPrivateProcessedAlert extends AbstractAlertMessage
{
    public function __construct(
        public string $text = 'bot.team.processed',
    ) {
    }
}
