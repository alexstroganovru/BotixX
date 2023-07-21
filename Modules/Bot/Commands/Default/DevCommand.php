<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Default;

use Modules\Bot\Commands\AbstractCommand;

class DevCommand extends AbstractCommand
{
    protected string $name = 'dev';

    protected array $aliases = ['developer', 'developers'];

    protected string $description = 'Shows information about the developer';

    public function handle(): void
    {
        $this->replyWithMessage([
            'text' => 'Developer - @alexstroganovdev',
        ]);
    }
}
