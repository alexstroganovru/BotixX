<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Command;

use Modules\UserTeam\Entities\Team\Team;

interface ChatsBotCommandHandlerContract extends AbstractBotCommandHandlerContract
{
    public function closeChatDialogs(Team $team): void;

    public function disablingChatAutoService(Team $team): void;
}
