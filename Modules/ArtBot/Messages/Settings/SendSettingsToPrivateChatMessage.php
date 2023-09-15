<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Settings;

use Modules\ArtBot\Messages\AbstractArtBotMessage;

final class SendSettingsToPrivateChatMessage extends AbstractArtBotMessage
{
    public function __construct(
        public string $text = 'artBot.chats.settings.sendToPrivateChat',
    ) {
    }
}
