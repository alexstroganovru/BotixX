<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Command;

interface BotCommandHandlerContract extends AbstractBotCommandHandlerContract
{
    public function init(): InitBotCommandHandlerContract;

    public function start(): StartBotCommandHandlerContract;
}
