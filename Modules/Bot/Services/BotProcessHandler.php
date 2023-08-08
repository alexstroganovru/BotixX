<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotProcessHandlerContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\User\Data\User\Provider\Telegram\CreateUserWithDataByTelegramRequest;
use Modules\User\Entities\User\User;
use Modules\User\Enums\User\UserStatusEnum;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Telegram\Bot\Api as TelegramClient;
use Telegram\Bot\Objects\ChatMember;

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
        $chat = $this->client->getChat(['chat_id' => $team->provider_id]);

        $team->status === TeamStatusEnum::NEW &&
        $this->repository->team()->changeStatusToActive($team);
        // TODO: Process the received chat data
    }

    public function processingTeamParticipants(Team $team): void
    {
        $team->data->type !== TeamTypeEnum::PRIVATE &&
        $this->processingTeamAdmins($team);
        // TODO: If there are options for analyzing users
    }

    private function processingTeamAdmins(Team $team): void
    {
        $telegramAdmins = $this->client->getChatAdministrators(['chat_id' => $team->provider_id]);

        $admins = collect($telegramAdmins)->map(fn (ChatMember $chatMember): TeamParticipant => $this
            ->processingTeamParticipant($team, $chatMember));

        $this->repository->team()->participant()->syncRoleToAdmins($team, $admins);
    }

    private function processingTeamParticipant(Team $team, ChatMember $chatMember): TeamParticipant
    {
        $request = CreateUserWithDataByTelegramRequest::fromTelegramUser($chatMember->user);

        try {
            $user = $this->repository->user()->findByTelegram($request->telegram_id);
        } catch (UserNotFound) {
            $user = $this->repository->user()->createWithDataByTelegram($request);
        }

        $team = $this->repository->identificationAndAddParticipantIfNotFound($team, $user);

        return $team->participant;
    }
}
