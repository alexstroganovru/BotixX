<?php

declare(strict_types=1);

namespace Modules\ArtBot\Commands\Base;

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
        $buttons = []; // TODO: add buttons

        $this->typing()->sendMessage(new ListChatsMessage(buttons: $buttons));
    }
}
