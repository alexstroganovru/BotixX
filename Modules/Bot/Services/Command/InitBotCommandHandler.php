<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command;

use App\Enums\LanguageEnum;
use InvalidArgumentException;
use JetBrains\PhpStorm\ArrayShape;
use Modules\Bot\Contracts\Service\Command\InitBotCommandHandlerContract;
use Modules\Bot\Jobs\Messaging\SendMessageToBot;
use Modules\Bot\Jobs\Processing\Team\ProcessingTeam;
use Modules\Bot\Jobs\Processing\Team\ProcessingTeamAdmins;
use Modules\Bot\Jobs\Processing\Team\ProcessingTeamParticipants;
use Modules\Bot\Jobs\Processing\User\LinkingUserToBot;
use Modules\Bot\Jobs\Processing\User\ProcessingUser;
use Modules\Bot\Messages\Alert\Chat\GroupProcessedAlert;
use Modules\Bot\Messages\Alert\Chat\PrivateProcessedAlert;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendMessageRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamWithDataByTelegramRequest;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\TeamLogTypeEnum;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;
use Modules\UserTeam\Exceptions\TeamTypeNotInit;
use Modules\UserTeam\Jobs\AddLogToTeam;
use Telegram\Bot\Objects\Chat as TelegramChat;
use Telegram\Bot\Objects\ChatMember;
use Telegram\Bot\Objects\Update as TelegramCommandData;
use Telegram\Bot\Objects\User as TelegramUser;

class InitBotCommandHandler implements InitBotCommandHandlerContract
{
    use Traits\CommandHandler;

    #[ArrayShape([Team::class, User::class])]
    public function authorization(TelegramCommandData $data): array
    {
        $user = $this->findOrCreateUser($data);

        auth()->login($user);

        $team = $this->findOrCreateTeam($data);
        $team = $this->repository()->identificationAndAddParticipantIfNotFound($team, $user);

        AddLogToTeam::dispatch($team, $data->toArray(), TeamLogTypeEnum::INIT_BY_TELEGRAM);

        return [$team, $user];
    }

    // ---

    public function linkingUser(User $user): void
    {
        ! $this->repository()->bot()->participant()->existsBy($this->getBot(), $user) &&
        $this->repository()->bot()->participant()->attach($this->getBot(), $user);
    }

    public function processingUser(User $user): void
    {
        $user->status === UserStatusEnum::NEW &&
        $this->repository()->user()->changeStatusToActive($user);
        // TODO: Process the received user data
    }

    // ---

    public function processingTeamParticipants(Team $team): void
    {
        // TODO: If there are options for analyzing users
    }

    public function processingTeam(Team $team): void
    {
        // TODO: Process the received chat data
        // $chat = $this->provider()->chats()->getChat(['chat_id' => $team->provider_id]);

        $team->status === TeamStatusEnum::NEW &&
        $this->repository()->team()->changeStatusToActive($team);

        $message = match ($team->type) {
            TeamTypeEnum::GROUP => (new GroupProcessedAlert())->toArray(),
            TeamTypeEnum::PRIVATE => (new PrivateProcessedAlert())->toArray(),
            default => throw new TeamTypeNotInit()
        };

        SendMessageToBot::dispatch(
            $this->getBot(),
            SendMessageRequest::from(array_merge($message, ['chat_id' => $team->provider_id]))
        );
    }

    public function processingTeamAdmins(Team $team): void
    {
        $admins = $this->provider()->chats()->getAdmins($team->provider_id);

        $adminIDs = collect($admins)
            ->map(fn (ChatMember $chatMember): TeamParticipant => $this->processingTeamParticipant($team, $chatMember))
            ->map(static fn (TeamParticipant $participant): string => $participant->getKey())
            ->toArray();

        $admins = $this->repository()->team()->participant()
            ->getByRole($team, [TeamParticipantRoleEnum::ADMIN, TeamParticipantRoleEnum::OWNER])
            ->whereNotIn('uuid', $adminIDs);

        $this->repository()->team()->participant()->changeRoleByCollection($team, $admins, $team->data->default_role);
    }

    // ---

    private function findOrCreateUser(TelegramCommandData $commandData): User
    {
        /** @var TelegramUser $user */
        $user = $commandData->isType('callback_query') ?
            $commandData->callbackQuery->from : $commandData->getMessage()->from;

        try {
            return $this->repository()->user()->findByTelegram($user->id);
        } catch (UserNotFound) {
            $request = CreateUserWithDataByTelegramRequest::fromTelegramUser($user);

            $userEntity = $this->repository()->user()->createWithDataByTelegram($request);

            LinkingUserToBot::dispatch($this->getBot(), $userEntity);
            ProcessingUser::dispatch($this->getBot(), $userEntity);

            return $userEntity;
        }
    }

    private function findOrCreateTeam(TelegramCommandData $commandData): Team
    {
        /** @var TelegramUser $user */
        $user = $commandData->getMessage()->from;

        /** @var TelegramChat $chat */
        $chat = $commandData->getChat();

        try {
            return $this->repository()->team()->findByTelegram($chat->id);
        } catch (TeamNotFound) {
            $language = LanguageEnum::fromSlug($user->language_code);
            $request = CreateTeamWithDataByTelegramRequest::fromTelegramChat($chat, $language);

            $teamEntity = $this->repository()->team()->createWithDataByTelegram($request);

            ProcessingTeam::dispatch($this->getBot(), $teamEntity);

            if ($teamEntity->data->type !== TeamTypeEnum::PRIVATE) {
                ProcessingTeamAdmins::dispatch($this->getBot(), $teamEntity);
                ProcessingTeamParticipants::dispatch($this->getBot(), $teamEntity);
            }

            return $teamEntity;
        }
    }

    private function processingTeamParticipant(Team $team, ChatMember $chatMember): TeamParticipant
    {
        $request = CreateUserWithDataByTelegramRequest::fromTelegramUser($chatMember->user);

        try {
            $role = TeamParticipantRoleEnum::fromTelegramStatus($chatMember->status);
        } catch (InvalidArgumentException) {
            $role = null;
        }
        try {
            $user = $this->repository()->user()->findByTelegram($request->telegram_id);
        } catch (UserNotFound) {
            $user = $this->repository()->user()->createWithDataByTelegram($request);
        }

        $team = $this->repository()->identificationAndAddParticipantIfNotFound($team, $user);

        ! $role && $role = $team->data->default_role ?? TeamParticipantRoleEnum::GUEST;

        $team->participant->role !== $role &&
        $this->repository()->team()->participant()->changeRoleByUser($team, $user, $role);

        return $team->participant;
    }
}
