<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Base\Stop;

use Modules\Bot\Messages\AbstractTextMessage;

final class StopDialogMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text = 'bot.stop.dialog',
    ) {
    }
}
