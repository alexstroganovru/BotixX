<?php

declare(strict_types=1);

namespace Modules\Bot\Commands;

use Modules\Bot\Actions\Traits;
use Modules\Bot\Contracts\Command\CommandContract;
use Telegram\Bot\Commands\Command;

abstract class AbstractCommand extends Command implements CommandContract
{
    use Traits\Command;
}
