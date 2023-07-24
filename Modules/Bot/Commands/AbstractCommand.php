<?php

declare(strict_types=1);

namespace Modules\Bot\Commands;

use Modules\Bot\Commands\Traits\ChatActions;
use Modules\Bot\Commands\Traits\Keyboard;
use Telegram\Bot\Commands\Command;

abstract class AbstractCommand extends Command
{
    use ChatActions;
    use Keyboard;

    public function handle(): void
    {
        $update = $this->getUpdate();

        logs()->info('StartedCommand');
        logs()->info('getUpdate', $update->toArray());
    }
}
