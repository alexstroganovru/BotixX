<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command;

use Modules\Bot\Contracts\Service\Command\BotCommandHandlerContract;
use Modules\Bot\Contracts\Service\Command\ChatsBotCommandHandlerContract;
use Modules\Bot\Contracts\Service\Command\InitBotCommandHandlerContract;
use Modules\Bot\Contracts\Service\Command\StartBotCommandHandlerContract;

class BotCommandHandler implements BotCommandHandlerContract
{
    use Traits\CommandHandler;

    public function init(): InitBotCommandHandlerContract
    {
        return new InitBotCommandHandler($this->getBot(), $this->provider(), $this->repository());
    }

    public function start(): StartBotCommandHandlerContract
    {
        return new StartBotCommandHandler($this->getBot(), $this->provider(), $this->repository());
    }

    public function chats(): ChatsBotCommandHandlerContract
    {
        return new ChatsBotCommandHandler($this->getBot(), $this->provider(), $this->repository());
    }
}
