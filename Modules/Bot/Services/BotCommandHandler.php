<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use App\Enums\LanguageEnum;
use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotCommandHandlerContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Exceptions\BotCommandHandlerNotInitException;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamBlocked;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamClosed;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamHasProblem;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamIsNew;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamIsProcessing;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamStatusNotInit;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamStopped;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamSuspended;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantBanned;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantDemoted;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantMuted;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantRemoved;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantStatusNotInit;
use Modules\Bot\Exceptions\Service\Bot\User\UserBlocked;
use Modules\Bot\Exceptions\Service\Bot\User\UserClosed;
use Modules\Bot\Exceptions\Service\Bot\User\UserHasProblem;
use Modules\Bot\Exceptions\Service\Bot\User\UserIsNew;
use Modules\Bot\Exceptions\Service\Bot\User\UserIsProcessing;
use Modules\Bot\Exceptions\Service\Bot\User\UserStatusNotInit;
use Modules\Bot\Exceptions\Service\Bot\User\UserStopped;
use Modules\Bot\Exceptions\Service\Bot\User\UserSuspended;
use Modules\Bot\Jobs\Bot\Processing\LinkingUserToBot;
use Modules\Bot\Jobs\Bot\Processing\ProcessingTeam;
use Modules\Bot\Jobs\Bot\Processing\ProcessingTeamParticipants;
use Modules\Bot\Jobs\Bot\Processing\ProcessingUser;
use Modules\Bot\Services\Traits\HasLanguage;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamWithDataByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantStatusEnum;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;
use Modules\UserTeam\Jobs\AddLogToTeam;
use Telegram\Bot\Api as TelegramClient;
use Telegram\Bot\Objects\Chat as TelegramChat;
use Telegram\Bot\Objects\Update as TelegramCommandData;
use Telegram\Bot\Objects\User as TelegramUser;

final class BotCommandHandler implements BotCommandHandlerContract
{
    use HasLanguage;

    private User $user;

    private Team $team;

    private TelegramCommandData $commandData;

    public function __construct(
        private readonly Bot $bot,
        private readonly TelegramClient $client,
        private readonly BaseBotRepositoryContract $repository,
    ) {
    }

    public function setCommandData(TelegramCommandData $commandData): self
    {
        $this->commandData = $commandData;

        return $this;
    }

    public function setTeam(Team $team): self
    {
        $this->team = $team;

        return $this;
    }

    public function getTeam(): Team
    {
        return $this->checkInit()->team;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;

        auth()->login($user);

        return $this;
    }

    public function getUser(): User
    {
        return $this->checkInit()->user;
    }

    // ---

    public function init(TelegramCommandData $commandData): void
    {
        $this->setCommandData($commandData);

        $this->setUser($this->findOrCreateUser());

        $team = $this->repository->identificationAndAddParticipantIfNotFound($this->findOrCreateTeam(), $this->user);

        $this->setTeam($team);

        $this->setLanguage(language: $this->team?->data?->language ?? $this->language);

        AddLogToTeam::dispatch($this->team, $this->commandData->toArray());

        $this->checkAccess();
    }

    // ---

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

    private function checkInit(): self
    {
        ! $this->commandData && throw new BotCommandHandlerNotInitException();

        return $this;
    }

    private function checkAccess(): void
    {
        $this->checkAccessByUser();
        $this->checkAccessByTeam();
        $this->checkAccessByTeamParticipant();
    }

    private function checkAccessByUser(): void
    {
        if ($this->user->status === UserStatusEnum::ACTIVE || (
            $this->user->status === UserStatusEnum::NEW &&
            $this->team->data->type !== TeamTypeEnum::PRIVATE
        )) {
            return;
        }

        match ($this->user->status) {
            UserStatusEnum::NEW => throw new UserIsNew(),
            UserStatusEnum::QUEUE,
            UserStatusEnum::PROCESSING => throw new UserIsProcessing(),
            UserStatusEnum::PAUSED => throw new UserSuspended(),
            UserStatusEnum::STOPPED => throw new UserStopped(),
            UserStatusEnum::FAILED => throw new UserHasProblem(),
            UserStatusEnum::BLOCKED => throw new UserBlocked(),
            UserStatusEnum::CLOSED => throw new UserClosed(),
            default => throw new UserStatusNotInit(),
        };
    }

    private function checkAccessByTeam(): void
    {
        if ($this->team->status === TeamStatusEnum::ACTIVE) {
            return;
        }

        match ($this->team->status) {
            TeamStatusEnum::NEW => throw new TeamIsNew(),
            TeamStatusEnum::QUEUE,
            TeamStatusEnum::PROCESSING => throw new TeamIsProcessing(),
            TeamStatusEnum::PAUSED => throw new TeamSuspended(),
            TeamStatusEnum::STOPPED => throw new TeamStopped(),
            TeamStatusEnum::FAILED => throw new TeamHasProblem(),
            TeamStatusEnum::BLOCKED => throw new TeamBlocked(),
            TeamStatusEnum::CLOSED => throw new TeamClosed(),
            default => throw new TeamStatusNotInit(),
        };
    }

    private function checkAccessByTeamParticipant(): void
    {
        if ($this->team->participant->status === TeamParticipantStatusEnum::ACTIVE) {
            return;
        }

        match ($this->team->participant->status) {
            TeamParticipantStatusEnum::MUTED => throw new TeamParticipantMuted(),
            TeamParticipantStatusEnum::DEMOTED => throw new TeamParticipantDemoted(),
            TeamParticipantStatusEnum::BANNED => throw new TeamParticipantBanned(),
            TeamParticipantStatusEnum::REMOVED => throw new TeamParticipantRemoved(),
            default => throw new TeamParticipantStatusNotInit(),
        };
    }
}
