<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Chats;

use Modules\Bot\Messages\AbstractTextMessage;

final class ListChatsMessage extends AbstractTextMessage
{
    public function __construct(
        public string $text = 'artBot.chats.list.text',
        public array $buttons = [],
    ) {
    }
}
