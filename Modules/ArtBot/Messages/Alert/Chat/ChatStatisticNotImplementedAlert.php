<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Alert\Chat;

use Modules\ArtBot\Messages\AbstractArtBotAlertMessage;

final class ChatStatisticNotImplementedAlert extends AbstractArtBotAlertMessage
{
    public function __construct(
        public string $text = 'artBot.chats.statistic.alert.notImplemented',
    ) {
    }
}
