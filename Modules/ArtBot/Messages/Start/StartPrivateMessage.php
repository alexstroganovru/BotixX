<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Start;

use Modules\Bot\Messages\AbstractTextMessage;

final class StartPrivateMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text = 'artBot.message.start.private.text',
        public array $buttons = [],
    ) {
    }
}
