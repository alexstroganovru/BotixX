<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Default;

use Modules\Bot\Commands\AbstractCommand;
use Telegram\Bot\Actions;

class ChatsCommand extends AbstractCommand
{
    protected string $name = 'chats';

    protected array $aliases = ['channels', 'groups', 'teams'];

    protected string $description = 'Shows chats that the user can manage';

    public function handle(): void
    {
        logs()->info('ChatsCommand');

        $this->replyWithChatAction(['action' => Actions::TYPING]);

        $this->replyWithMessage([
            'text' => 'You have opened chats that you can manage',
        ]);
    }
}
