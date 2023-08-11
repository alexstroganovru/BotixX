<?php

namespace Modules\Bot\Jobs\Bot\Processing;

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Jobs\Bot\AbstractBotJob;
use Modules\UserTeam\Entities\Team\Team;

final class ProcessingTeamParticipants extends AbstractBotJob
{
    public function __construct(
        public readonly Bot $bot,
        public readonly Team $team,
    ) {
    }

    public function handle(): void
    {
        $this->getBotService()->processHandler()->processingTeamParticipants($this->team);
    }
}
