<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Chats;

use Modules\ArtBot\Messages\AbstractArtBotMessageWithMenu;
use Modules\Bot\Data\Command\KeyboardConfig;
use Modules\Bot\Enums\Message\KeyboardTypeEnum;

final class ChatMessage extends AbstractArtBotMessageWithMenu
{
    public function __construct(
        public string $text = 'artBot.chats.element.text',
        public array $buttons = [
            [
                'text' => 'artBot.chats.element.buttons.services.addNew',
                'callback_data' => 'chats:{{ID}}:services:addNew',
            ],
            [
                'text' => 'artBot.chats.element.buttons.services.list',
                'callback_data' => 'chats:{{ID}}:services:list',
            ],
            [
                [
                    'text' => 'artBot.chats.element.buttons.statistics',
                    'callback_data' => 'chats:{{ID}}:statistics:list',
                ],
                [
                    'text' => 'artBot.chats.element.buttons.settings',
                    'callback_data' => 'chats:{{ID}}:settings:list',
                ],
            ],
            [
                'text' => 'bot.command.back',
                'callback_data' => 'chats:back',
            ],
        ],
        public KeyboardConfig $keyboardConfig = new KeyboardConfig(type: KeyboardTypeEnum::INLINE),
    ) {
    }
}
