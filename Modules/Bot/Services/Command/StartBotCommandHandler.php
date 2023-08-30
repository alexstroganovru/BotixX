<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command;

use Modules\Bot\Contracts\Service\Command\StartBotCommandHandlerContract;

class StartBotCommandHandler implements StartBotCommandHandlerContract
{
    use Traits\CommandHandler;
}
