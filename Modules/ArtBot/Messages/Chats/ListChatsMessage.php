<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Chats;

use Modules\ArtBot\Messages\AbstractArtBotMessage;

final class ListChatsMessage extends AbstractArtBotMessage
{
    public function __construct(
        public string $text = 'artBot.chats.list.text',
        public array $buttons = [],
    ) {
    }
}
