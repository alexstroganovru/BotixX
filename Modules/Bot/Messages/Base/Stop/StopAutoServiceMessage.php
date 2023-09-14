<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Base\Stop;

use Modules\Bot\Messages\AbstractTextMessage;

final class StopAutoServiceMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text = 'bot.stop.autoService',
    ) {
    }
}
