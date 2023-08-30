<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Alert\Chat;

use Modules\Bot\Messages\AbstractAlertMessage;

class GroupProcessedAlert extends AbstractAlertMessage
{
    public function __construct(
        public string $text = 'bot.chat.group.processed',
    ) {
    }
}
