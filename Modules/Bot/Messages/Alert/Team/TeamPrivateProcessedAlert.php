<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Alert\Team;

use Modules\ArtBot\Messages\Start\StartPrivateMessage;

class TeamPrivateProcessedAlert extends StartPrivateMessage
{
    public function __construct(
        public string $text = 'bot.team.processed',
    ) {
        parent::__construct(text: $this->text);
    }
}
