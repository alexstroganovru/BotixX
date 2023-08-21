<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Illuminate\Support\Collection;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;
use Telegram\Bot\Objects\Update as TelegramCommandData;

interface BotCommandHandlerContract
{
    public function setTeam(Team $team): self;

    public function getTeam(): Team;

    public function setUser(User $user): self;

    public function getUser(): User;

    public function setCommandData(TelegramCommandData $commandData): self;

    public function getCommandData(): TelegramCommandData;

    public function init(TelegramCommandData $commandData): void;
}
