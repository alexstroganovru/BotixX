<?php

declare(strict_types=1);

namespace Modules\ArtBot\Commands\Base;

use Modules\ArtBot\Messages\Chats\StartChatsMessage;
use Modules\Bot\Commands\AbstractCommand;

class ChatsCommand extends AbstractCommand
{
    protected string $name = 'chats';

    protected string $description = 'Shows chats that the user can manage';

    protected bool $removeReplyMessage = true;

    public function run(): void
    {
        $this->typing()->sendMessage(new StartChatsMessage());
    }
}
