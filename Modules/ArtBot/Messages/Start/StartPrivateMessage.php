<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Start;

use Modules\ArtBot\Messages\AbstractArtBotMessageWithMenu;
use Modules\Bot\Data\Command\KeyboardConfig;
use Modules\Bot\Enums\Message\KeyboardTypeEnum;

class StartPrivateMessage extends AbstractArtBotMessageWithMenu
{
    public function __construct(
        public string $text = 'artBot.start.private.text',
        public array $buttons = [
            [
                'text' => 'artBot.start.private.buttons.chats',
                'callback_data' => 'chats:list',
            ],
            [
                [
                    'text' => 'artBot.start.private.buttons.help',
                    'callback_data' => 'help:list',
                ],
                [
                    'text' => 'artBot.start.private.buttons.settings',
                    'callback_data' => 'settings:list',
                ],
            ],
        ],
        public KeyboardConfig $keyboardConfig = new KeyboardConfig(type: KeyboardTypeEnum::APP, isOneTime: false)
    ) {
    }
}
