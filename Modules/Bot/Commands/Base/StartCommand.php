<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;
use Telegram\Bot\Objects\User;

class StartCommand extends AbstractCommand
{
    protected string $name = 'start';

    protected array $aliases = ['restart', 'init'];

    protected string $description = 'Start/restart of the bot';

    public function run(): void
    {
        $this->typing();

        /** @var User $user */
        $user = $this->getUpdate()->getMessage()->from;

        $this->replyMessage(ReplyMessageRequest::from(['text' => "Hello {$user->username}! You initialed this bot"]));
    }
}
