<?php

declare(strict_types=1);

namespace Modules\ArtBot\Contracts\Service\Command;

use Illuminate\Support\Collection;
use Modules\ArtBot\Data\Chats\GetChatRequest;
use Modules\Bot\Contracts\Service\Command\AbstractBotCommandHandlerContract;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;

interface ChatsArtBotCommandHandlerContract extends AbstractBotCommandHandlerContract
{
    public function getChat(User $user, GetChatRequest $request): Team;

    public function getChats(User $user): Collection;
}
