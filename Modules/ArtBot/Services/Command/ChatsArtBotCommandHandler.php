<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services\Command;

use Illuminate\Support\Collection;
use Modules\ArtBot\Contracts\Service\Command\ChatsArtBotCommandHandlerContract;
use Modules\ArtBot\Data\Chats\GetChatRequest;
use Modules\ArtBot\Exceptions\Command\ChatNotFound;
use Modules\ArtBot\Exceptions\Command\Chats\ChatsListIsEmpty;
use Modules\Bot\Services\Command\ChatsBotCommandHandler;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\Team\UserOwnTeamNotFound;
use Modules\UserTeam\Entities\Team\Team;

final class ChatsArtBotCommandHandler extends ChatsBotCommandHandler implements ChatsArtBotCommandHandlerContract
{
    public function getChat(User $user, GetChatRequest $request): Team
    {
        try {
            if (is_numeric($request->slug)) {
                return $this->repository()->user()->team()->findOwnByIndex($user, ((int) $request->slug - 1));
            }

            return $this->repository()->user()->team()->findOwnBySlug($user, $request->slug);
        } catch (UserOwnTeamNotFound) {
            throw new ChatNotFound();
        }
    }

    public function getChats(User $user): Collection
    {
        $teams = $this->repository()->user()->team()->getOwnList($user);

        $teams->isEmpty() && throw new ChatsListIsEmpty();

        return $teams;
    }
}
