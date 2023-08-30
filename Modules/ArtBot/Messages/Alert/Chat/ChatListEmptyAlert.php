<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Alert\Chat;

use Modules\ArtBot\Messages\AbstractArtBotAlertMessage;

final class ChatListEmptyAlert extends AbstractArtBotAlertMessage
{
    public function __construct(
        public string $text = 'artBot.chats.list.text.alert.isEmpty',
    ) {
    }
}
