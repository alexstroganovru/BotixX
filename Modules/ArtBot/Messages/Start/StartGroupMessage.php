<?php

declare(strict_types=1);

namespace Modules\ArtBot\Messages\Start;

use Modules\ArtBot\Messages\AbstractArtBotMessage;

class StartGroupMessage extends AbstractArtBotMessage
{
    public function __construct(
        public string $text = 'artBot.start.group.text',
    ) {
    }
}
