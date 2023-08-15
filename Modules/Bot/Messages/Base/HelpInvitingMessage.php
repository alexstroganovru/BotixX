<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Base;

use Modules\Bot\Messages\AbstractTextMessage;

class HelpInvitingMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text = 'bot.help.inviting',
    ) {
    }
}
