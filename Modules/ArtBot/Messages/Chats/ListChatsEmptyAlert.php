<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Chats;

use Modules\ArtBot\Messages\AbstractArtBotAlertMessage;

final class ListChatsEmptyAlert extends AbstractArtBotAlertMessage
{
    public function __construct(
        public string $text = 'artBot.chats.list.text.alert.isEmpty',
    ) {
    }
}
