<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use InvalidArgumentException;
use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotProcessHandlerContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Jobs\Bot\Messaging\SendMessageToBot;
use Modules\Bot\Jobs\Bot\Processing\ProcessingTeamAdmins;
use Modules\Bot\Messages\Alert\Team\TeamGroupProcessedAlert;
use Modules\Bot\Messages\Alert\Team\TeamPrivateProcessedAlert;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\SendMessageRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Modules\UserTeam\Exceptions\TeamTypeNotInit;
use Telegram\Bot\Api as TelegramClient;
use Telegram\Bot\Objects\ChatMember;

final readonly class BotProcessHandler implements BotProcessHandlerContract
{
    public function __construct(
        private Bot $bot,
        private TelegramClient $client,
        private BaseBotRepositoryContract $repository,
    ) {
    }

    public function linkingUserToBot(User $user): void
    {
        ! $this->repository->bot()->participant()->existsBy($this->bot, $user) &&
        $this->repository->bot()->participant()->attach($this->bot, $user);
    }

    public function processingUser(User $user): void
    {
        $user->status === UserStatusEnum::NEW &&
        $this->repository->user()->changeStatusToActive($user);
        // TODO: Process the received user data
    }

    public function processingTeam(Team $team): void
    {
        // TODO: Process the received chat data
        // $chat = $this->client->getChat(['chat_id' => $team->provider_id]);

        $team->status === TeamStatusEnum::NEW &&
        $this->repository->team()->changeStatusToActive($team);

        $message = match ($team->type) {
            TeamTypeEnum::GROUP => (new TeamGroupProcessedAlert())->toArray(),
            TeamTypeEnum::PRIVATE => (new TeamPrivateProcessedAlert())->toArray(),
            default => throw new TeamTypeNotInit()
        };

        SendMessageToBot::dispatch(
            $this->bot,
            SendMessageRequest::from(array_merge($message, ['chat_id' => $team->provider_id]))
        );
    }

    public function processingTeamParticipants(Team $team): void
    {
        $team->data->type !== TeamTypeEnum::PRIVATE &&
        ProcessingTeamAdmins::dispatch($this->bot, $team);
        // TODO: If there are options for analyzing users
    }

    public function processingTeamAdmins(Team $team): void
    {
        $adminIDs = collect($this->client->getChatAdministrators(['chat_id' => $team->provider_id]))
            ->map(fn (ChatMember $chatMember): TeamParticipant => $this->processingTeamParticipant($team, $chatMember))
            ->map(static fn (TeamParticipant $participant): string => $participant->getKey())
            ->toArray();

        $admins = $this->repository->team()->participant()
            ->getByRole($team, [TeamParticipantRoleEnum::ADMIN, TeamParticipantRoleEnum::OWNER])
            ->whereNotIn('uuid', $adminIDs);

        $this->repository->team()->participant()->changeRoleByCollection($team, $admins, $team->data->default_role);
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
            $user = $this->repository->user()->findByTelegram($request->telegram_id);
        } catch (UserNotFound) {
            $user = $this->repository->user()->createWithDataByTelegram($request);
        }

        $team = $this->repository->identificationAndAddParticipantIfNotFound($team, $user);

        ! $role && $role = $team->data->default_role ?? TeamParticipantRoleEnum::GUEST;

        $team->participant->role !== $role &&
        $this->repository->team()->participant()->changeRoleByUser($team, $user, $role);

        return $team->participant;
    }
}
