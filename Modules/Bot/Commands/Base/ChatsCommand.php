<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;

class ChatsCommand extends AbstractCommand
{
    protected string $name = 'chats';

    protected array $aliases = ['channels', 'groups', 'teams'];

    protected string $description = 'Shows chats that the user can manage';

    public function run(): void
    {
        $this->typing()
            ->replyMessage(ReplyMessageRequest::from(['text' => 'You have opened chats that you can manage']));
    }
}
