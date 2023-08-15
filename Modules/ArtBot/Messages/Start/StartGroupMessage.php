<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Start;

use Modules\Bot\Messages\AbstractTextMessage;

class StartGroupMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text = 'artBot.message.start.group.text',
        public array $buttons = [
            [
                'text' => 'artBot.message.start.group.btn1',
                'callback_data' => '!/chats',
            ],
        ],
    ) {
    }
}
