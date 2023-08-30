<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services\Command;

use Modules\ArtBot\Contracts\Service\Command\ChatsArtBotCommandHandlerContract;
use Modules\Bot\Services\Command\BotCommandHandler;

final class ArtBotCommandHandler extends BotCommandHandler
{
    public function chats(): ChatsArtBotCommandHandlerContract
    {
        return new ChatsArtBotCommandHandler($this->getBot(), $this->provider(), $this->repository());
    }
}
