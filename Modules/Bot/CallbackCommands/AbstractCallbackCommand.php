<?php

declare(strict_types=1);

namespace Modules\Bot\CallbackCommands;

use AlexStroganovRu\TelegramBotCallbackCommands\CallbackCommand;
use Modules\Bot\Actions\Traits;
use Modules\Bot\Contracts\Command\CallbackCommandContract;

abstract class AbstractCallbackCommand extends CallbackCommand implements CallbackCommandContract
{
    use Traits\Command;
}
