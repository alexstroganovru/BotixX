<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Base;

use Modules\Bot\Commands\AbstractCommand;

class DevCommand extends AbstractCommand
{
    protected string $name = 'dev';

    protected array $aliases = ['developer', 'developers'];

    protected string $description = 'Shows information about the developer';

    public function run(): void
    {
        $this->typing()->replyMessage(__('Developer - @alexstroganovdev'));
    }
}
