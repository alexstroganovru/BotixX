<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Base\Default;

use Modules\Bot\Data\Command\KeyboardConfig;
use Modules\Bot\Messages\AbstractTextMessage;

class DefaultMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text,
        public array $buttons = [],
        public KeyboardConfig $keyboardConfig = new KeyboardConfig()
    ) {
    }
}
