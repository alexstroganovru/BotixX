<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services\Command;

use Modules\ArtBot\Contracts\Service\Command\SettingsArtBotCommandHandlerContract;
use Modules\ArtBot\Data\Settings\GetSettingData;
use Modules\ArtBot\Exceptions\Command\ChatMemberNotOwner;
use Modules\ArtBot\Exceptions\Command\ChatNotFound;
use Modules\Bot\Exceptions\Command\BotChatTypeNotInit;
use Modules\Bot\Exceptions\Command\BotParticipantNotFound;
use Modules\Bot\Services\Command\Traits;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

final class SettingsArtBotCommandHandler implements SettingsArtBotCommandHandlerContract
{
    use Traits\CommandHandler;

    public function getSettings(Team $team, User $user): GetSettingData
    {
        ! $this->repository()->team()->participant()->existsByUser($team, $user) && throw new ChatNotFound();

        return match ($team->data->type) {
            TeamTypeEnum::PRIVATE => $this->getSettingsToPrivate($team),
            TeamTypeEnum::GROUP => $this->getSettingsToGroup($team, $user),
            default => throw new BotChatTypeNotInit(),
        };
    }

    private function getSettingsToPrivate(Team $team): GetSettingData
    {
        return GetSettingData::from([]);
    }

    private function getSettingsToGroup(Team $team, User $user): GetSettingData
    {
        ! $this->repository()->team()->participant()->findByUserEntity($team, $user)->isOwner() &&
        throw new ChatMemberNotOwner();

        ! $this->repository()->bot()->participant()->existsByEntity($this->getBot(), $user) &&
        throw new BotParticipantNotFound();

        return GetSettingData::from([]);
    }
}
