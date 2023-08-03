<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use App\Enums\LanguageEnum;
use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotCommandHandlerContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamBlocked;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamClosed;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamHasProblem;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamIsProcessing;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamStatusNotInit;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamStopped;
use Modules\Bot\Exceptions\Service\Bot\Team\TeamSuspended;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantBanned;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantDemoted;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantMuted;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantRemoved;
use Modules\Bot\Exceptions\Service\Bot\TeamParticipant\TeamParticipantStatusNotInit;
use Modules\Bot\Jobs\Bot\LinkingUserToBot;
use Modules\Bot\Jobs\Bot\ProcessingTeam;
use Modules\Bot\Jobs\Bot\ProcessingTeamParticipants;
use Modules\Bot\Services\Traits\HasLanguage;
use Modules\Bot\Services\Traits\HasUser;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamWithDataByTelegramRequest;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantStatusEnum;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;
use Modules\UserTeam\Exceptions\Model\Team\Participant\TeamParticipantNotFound;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;
use Telegram\Bot\Api as TelegramClient;
use Telegram\Bot\Objects\Chat;
use Telegram\Bot\Objects\Update;
use Telegram\Bot\Objects\User as TelegramUser;

final class BotCommandHandler implements BotCommandHandlerContract
{
    use HasLanguage;
    use HasUser;

    private Team $team;

    public function __construct(
        private readonly Bot $bot,
        private readonly TelegramClient $client,
        private readonly BaseBotRepositoryContract $repository,
        private readonly Update $commandData,
    ) {
        $user = $this->findOrCreateUser();

        $this->setUser($user);

        $this->initTeam($user, $this->findOrCreateTeam());

        $this->setLanguage(language: $this->team?->data?->language ?? $this->language);

        $this->checkAccess();
    }

    private function findOrCreateUser(): User
    {
        /** @var TelegramUser $user */
        $user = $this->commandData->getMessage()->from;

        $this->language = LanguageEnum::fromSlug($user->languageCode);

        try {
            $userEntity = $this->repository->user->findByTelegram($user->id);
        } catch (UserNotFound) {
            $request = CreateUserWithDataByTelegramRequest::fromTelegramUser($user);

            $userEntity = $this->repository->user->createWithDataByTelegram($request);
        }

        LinkingUserToBot::dispatch($this->bot, $userEntity);

        return $userEntity;
    }

    private function findOrCreateTeam(): Team
    {
        /** @var Chat $chat */
        $chat = $this->commandData->getChat();

        try {
            return $this->repository->team->findByTelegram($chat->id);
        } catch (TeamNotFound) {
            $request = CreateTeamWithDataByTelegramRequest::fromTelegramChat($chat, language: $this->language);

            $teamEntity = $this->repository->team->createWithDataByTelegram($request);

            ProcessingTeam::dispatch($this->bot, $teamEntity);

            ProcessingTeamParticipants::dispatch($this->bot, $teamEntity);

            return $teamEntity;
        }
    }

    private function initTeam(User $user, Team $team): void
    {
        try {
            $this->team = $this->repository->identification($team, $user);
        } catch (TeamParticipantNotFound) {
            $this->repository->team->participant->addNew($team, $user);
            $this->team = $this->repository->identification($team, $user);
        }
    }

    private function checkAccess(): void
    {
        $this->checkAccessByTeam();
        $this->checkAccessByTeamParticipant();
    }

    private function checkAccessByTeam(): void
    {
        if ($this->team->status === TeamStatusEnum::ACTIVE) {
            return;
        }

        match ($this->team->status) {
            TeamStatusEnum::NEW,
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
