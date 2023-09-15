<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services\Command;

use Modules\ArtBot\Contracts\Service\Command\ChatsArtBotCommandHandlerContract;
use Modules\ArtBot\Contracts\Service\Command\SettingsArtBotCommandHandlerContract;
use Modules\Bot\Services\Command\BotCommandHandler;

final class ArtBotCommandHandler extends BotCommandHandler
{
    public function chats(): ChatsArtBotCommandHandlerContract
    {
        return new ChatsArtBotCommandHandler($this->getBot(), $this->provider(), $this->repository());
    }

    public function settings(): SettingsArtBotCommandHandlerContract
    {
        return new SettingsArtBotCommandHandler($this->getBot(), $this->provider(), $this->repository());
    }
}
