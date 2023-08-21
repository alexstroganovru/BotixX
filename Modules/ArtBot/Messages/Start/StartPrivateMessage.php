<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Start;

use Modules\ArtBot\Messages\AbstractArtBotMessage;
use Modules\Bot\Data\Command\KeyboardConfig;

class StartPrivateMessage extends AbstractArtBotMessage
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
