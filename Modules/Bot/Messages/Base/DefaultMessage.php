<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Base;

use Modules\Bot\Messages\AbstractTextMessage;

class DefaultMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text,
        public array $buttons = [],
    ) {
    }
}
