<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Default\Helps;

use Modules\Bot\Commands\AbstractCommand;
use Telegram\Bot\Actions;

class HelpInvitingCommand extends AbstractCommand
{
    protected string $name = 'help::inviting';

    protected string $description = 'Shows information about the teams to which the bot is invited';

    public function handle(): void
    {
        logs()->info('HelpCommand');

        $this->replyWithChatAction(['action' => Actions::TYPING]);

        $this->replyWithMessage([
            'text' => 'You have opened a page for help',
        ]);
    }
}
