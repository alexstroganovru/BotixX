<?php

namespace Modules\Bot\Jobs\Bot;

use Modules\Bot\Entities\Bot\Bot;
use Modules\UserTeam\Entities\Team\Team;

final class ProcessingTeamParticipants extends AbstractBotJob
{
    public function __construct(
        private readonly Bot $bot,
        private readonly Team $team,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->processHandler()->processingTeamParticipants($this->team);
    }
}
