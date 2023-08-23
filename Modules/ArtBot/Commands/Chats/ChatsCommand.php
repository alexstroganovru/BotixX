<?php

declare(strict_types=1);

namespace Modules\ArtBot\Commands\Chats;

use Modules\ArtBot\Messages\Chats\ListChatsEmptyAlert;
use Modules\ArtBot\Messages\Chats\ListChatsMessage;
use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Contracts\Command\CommandForPrivate;

class ChatsCommand extends AbstractCommand implements CommandForPrivate
{
    protected string $name = 'chats';

    protected string $description = 'Shows chats that the user can manage';

    protected bool $removeReplyMessage = true;

    public function runToPrivate(): void
    {
        $this->typing();

        $teams = $this->botService->commandHandler()->getUserTeams();

        $teams->isEmpty() ? $this->sendMessage(new ListChatsEmptyAlert()) :
            $this->sendMessage(new ListChatsMessage(list: $teams));
    }
}
