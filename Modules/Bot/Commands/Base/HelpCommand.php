<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Messages\Base\HelpIndexMessage;
use Modules\Bot\Messages\Base\HelpInvitingMessage;

class HelpCommand extends AbstractCommand
{
    protected string $name = 'help';

    protected string $description = 'Shows help information\'s';

    protected string $pattern = '{theme}';

    public function run(): void
    {
        $this->typing()->factory($this->argument('theme', 'index'));
    }

    private function factory(string $command): void
    {
        match ($command) {
            'inviting' => $this->sendMessage(new HelpInvitingMessage()),
            default => $this->sendMessage(new HelpIndexMessage()),
        };
    }
}
