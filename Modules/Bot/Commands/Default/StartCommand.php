<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Default;

use Modules\Bot\Commands\AbstractCommand;
use Telegram\Bot\Actions;

class StartCommand extends AbstractCommand
{
    protected string $name = 'start';

    protected array $aliases = ['restart', 'init'];

    protected string $description = 'Start/restart of the bot';

    public function handle(): void
    {
        logs()->info('StartCommand');
        logs()->info('getUpdate', $this->getUpdate()->toArray());
        logs()->info('Message', $this->getUpdate()->getMessage()->toArray());

        $username = $this->getUpdate()->getMessage()->from->username;

        $this->replyWithChatAction(['action' => Actions::TYPING]);

        $this->replyWithMessage([
            'text' => "Hello {$username}! You initialed this bot",
        ]);
    }
}
