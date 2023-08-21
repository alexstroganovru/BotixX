<?php

declare(strict_types=1);

namespace Modules\Bot\Messages\Alert\Team;

use Modules\ArtBot\Messages\Start\StartGroupMessage;

class TeamGroupProcessedAlert extends StartGroupMessage
{
    public function __construct(
        public string $text = 'bot.team.processed',
    ) {
        parent::__construct(text: $this->text);
    }
}
