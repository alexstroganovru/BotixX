<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Default\Helps;

use Modules\Bot\Commands\AbstractCommand;
use Telegram\Bot\Actions;

class HelpCommand extends AbstractCommand
{
    protected string $name = 'help';

    protected string $description = 'Shows help information\'s';

    public function handle(): void
    {
        logs()->info('HelpCommand');

        $this->replyWithChatAction(['action' => Actions::TYPING]);

        $this->replyWithMessage([
            'text' => 'You have opened a page for help',
        ]);
    }
}
