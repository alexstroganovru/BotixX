<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Command;

use JetBrains\PhpStorm\ArrayShape;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;
use Telegram\Bot\Objects\Update as TelegramCommandData;

interface InitBotCommandHandlerContract extends AbstractBotCommandHandlerContract
{
    #[ArrayShape(['team' => Team::class, 'user' => User::class])]
    public function authorization(TelegramCommandData $data): array;

    // ---

    public function linkingUser(User $user): void;

    public function processingUser(User $user): void;

    // ---

    public function processingTeam(Team $team): void;

    public function processingTeamParticipants(Team $team): void;

    public function processingTeamAdmins(Team $team): void;
}
