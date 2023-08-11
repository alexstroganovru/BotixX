<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Telegram\Bot\Objects\User as TelegramUser;

class StartCommand extends AbstractCommand
{
    protected string $name = 'start';

    protected array $aliases = ['restart', 'init'];

    protected string $description = 'Start/restart of the bot';

    protected bool $removeReplyMessage = true;

    public function run(): void
    {
        $this->typing();

        /** @var TelegramUser $user */
        $user = $this->getUpdate()->getMessage()->from;

        $this->replyMessage(__('Hello :username! You initialed this bot', ['username' => $user->username]));
    }
}
