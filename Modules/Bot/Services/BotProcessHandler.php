<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotProcessHandlerContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;
use Telegram\Bot\Api as TelegramClient;

final class BotProcessHandler implements BotProcessHandlerContract
{
    public function __construct(
        private readonly Bot $bot,
        private readonly TelegramClient $client,
        private readonly BaseBotRepositoryContract $repository,
    ) {
    }

    public function linkingUserToBot(User $user): void
    {
        ! $this->repository->team->participant->exists($this->bot, $user) &&
        $this->repository->team->participant->attach($this->bot, $user);
    }

    public function processingUser(User $user): void
    {
        // TODO: Implement processingUser() method.
    }

    public function processingTeam(Team $team): void
    {
        // TODO: Implement processingTeam() method.
    }

    public function processingTeamParticipants(Team $team): void
    {
        // TODO: Implement processingTeamParticipants() method.
    }
}
