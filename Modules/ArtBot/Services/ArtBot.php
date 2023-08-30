<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services;

use Modules\ArtBot\Services\Command\ArtBotCommandHandler;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Contracts\Service\Command\BotCommandHandlerContract;
use Modules\Bot\Services\AbstractBot;

final class ArtBot extends AbstractBot implements BotContract
{
    public function commandHandler(): BotCommandHandlerContract
    {
        return new ArtBotCommandHandler($this->getBot(), $this->provider(), $this->repository());
    }
}
