<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Alert;

use Modules\Bot\Messages\AbstractAlertMessage;

class FatalErrorMessageAlertMessage extends AbstractAlertMessage
{
    public function __construct(
        public string $text = 'bot.error.fatal',
    ) {
    }
}
