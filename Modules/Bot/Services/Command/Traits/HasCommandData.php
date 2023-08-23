<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command\Traits;

use App\Enums\LanguageEnum;
use Modules\Bot\Jobs\Bot\Processing\LinkingUserToBot;
use Modules\Bot\Jobs\Bot\Processing\ProcessingTeam;
use Modules\Bot\Jobs\Bot\Processing\ProcessingTeamParticipants;
use Modules\Bot\Jobs\Bot\Processing\ProcessingUser;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamWithDataByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;
use Modules\UserTeam\Jobs\AddLogToTeam;
use Telegram\Bot\Objects\Chat as TelegramChat;
use Telegram\Bot\Objects\Update as TelegramCommandData;
use Telegram\Bot\Objects\User as TelegramUser;

trait HasCommandData
{
    private TelegramCommandData $commandData;

    public function setCommandData(TelegramCommandData $commandData): self
    {
        $this->commandData = $commandData;

        return $this;
    }

    public function getCommandData(): TelegramCommandData
    {
        return $this->commandData;
    }

    public function init(TelegramCommandData $commandData): void
    {
        $this->setCommandData($commandData);

        $this->setUser($this->findOrCreateUser(), isAutoCheck: false);

        $team = $this->repository->identificationAndAddParticipantIfNotFound($this->findOrCreateTeam(), $this->user);

        $this->setTeam($team);

        $this->setLanguage(language: $this->team?->data?->language ?? $this->language);

        AddLogToTeam::dispatch($this->team, $this->commandData->toArray());

        $this->checkAccess();
    }

    private function findOrCreateUser(): User
    {
        /** @var TelegramUser $user */
        $user = $this->commandData->getMessage()->from;

        $this->language = LanguageEnum::fromSlug($user->languageCode);

        try {
            return $this->repository->user()->findByTelegram($user->id);
        } catch (UserNotFound) {
            $request = CreateUserWithDataByTelegramRequest::fromTelegramUser($user);

            $userEntity = $this->repository->user()->createWithDataByTelegram($request);

            LinkingUserToBot::dispatch($this->bot, $userEntity);
            ProcessingUser::dispatch($this->bot, $userEntity);

            return $userEntity;
        }
    }

    private function findOrCreateTeam(): Team
    {
        /** @var TelegramChat $chat */
        $chat = $this->commandData->getChat();

        try {
            return $this->repository->team()->findByTelegram($chat->id);
        } catch (TeamNotFound) {
            $request = CreateTeamWithDataByTelegramRequest::fromTelegramChat($chat, language: $this->language);

            $teamEntity = $this->repository->team()->createWithDataByTelegram($request);

            ProcessingTeam::dispatch($this->bot, $teamEntity);
            ProcessingTeamParticipants::dispatch($this->bot, $teamEntity);

            return $teamEntity;
        }
    }
}
