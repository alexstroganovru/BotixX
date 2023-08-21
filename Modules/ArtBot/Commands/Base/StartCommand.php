<?php

declare(strict_types=1);

namespace Modules\ArtBot\Commands\Base;

use Modules\ArtBot\Messages\Start\StartGroupMessage;
use Modules\ArtBot\Messages\Start\StartPrivateMessage;
use Modules\Bot\Commands\AbstractCommand;
use Modules\Bot\Contracts\Command\CommandForGroup;
use Modules\Bot\Contracts\Command\CommandForPrivate;

class StartCommand extends AbstractCommand implements CommandForGroup, CommandForPrivate
{
    protected string $name = 'start';

    protected array $aliases = ['s', 'restart', 'rs'];

    protected string $description = 'Start/restart of the bot';

    protected bool $removeReplyMessage = true;

    public function runToPrivate(): void
    {
        $this->typing()->sendMessage(new StartPrivateMessage());
    }

    public function runToGroup(): void
    {
        $this->typing()->sendMessage(new StartGroupMessage());
    }
}
