<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Start;

use Modules\Bot\Data\Command\KeyboardConfig;
use Modules\Bot\Messages\AbstractTextMessage;

final class StartPrivateMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text = 'artBot.start.private.text',
        public array $buttons = [
            ['text' => 'artBot.start.private.buttons.chats'],
            [
                ['text' => 'artBot.start.private.buttons.help'],
                ['text' => 'artBot.start.private.buttons.settings'],
            ],
        ],
        public KeyboardConfig $keyboardConfig = new KeyboardConfig(isInline: false, isOneTime: false)
    ) {
    }
}
