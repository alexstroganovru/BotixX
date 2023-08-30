<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Alert\Chat;

use Modules\Bot\Messages\AbstractAlertMessage;

class PrivateProcessedAlert extends AbstractAlertMessage
{
    public function __construct(
        public string $text = 'bot.chat.private.processed',
    ) {
    }
}
