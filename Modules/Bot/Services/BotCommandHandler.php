<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use App\Enums\LanguageEnum;
use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotCommandHandlerContract;
use Modules\User\Data\User\Provider\Telegram\CreateUserByTelegramRequest;
use Modules\User\Exceptions\Model\User\UserNotFound;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamByTelegramRequest;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Modules\UserTeam\Exceptions\Model\Team\TeamNotFound;
use Telegram\Bot\Api as TelegramClient;
use Telegram\Bot\Objects\Chat;
use Telegram\Bot\Objects\Update;
use Telegram\Bot\Objects\User as TelegramUser;

final class BotCommandHandler implements BotCommandHandlerContract
{
    private LanguageEnum $language = LanguageEnum::EN;

    public function __construct(
        private readonly TelegramClient $client,
        private readonly BaseBotRepositoryContract $repository,
        private readonly Update $commandData,
    ) {
        $this->init();
    }

    public function init(): void
    {
        $this->initUser();

        /** @var TelegramUser $user */
        $user = $this->commandData->getMessage()->from;

        /** @var Chat $chat */
        $chat = $this->commandData->getChat();

        $this->language = LanguageEnum::fromSlug($user->languageCode);

        $userRequest = CreateUserByTelegramRequest::from(
            [
                'telegram_id' => $user->id,
                'username' => $user->username,
                'name' => $user->firstName,
                'lastname' => $user->lastName,
                'language' => $this->language,
            ],
        );

        $teamRequest = CreateTeamByTelegramRequest::from(
            [
                'provider_id' => $chat->id,
                'type' => TeamTypeEnum::fromTelegramChatType($chat->type),
                'title' => $chat->title ?? $chat->username ??
                        implode(' ', array_filter([$chat->firstName, $chat->lastName])),
                'language' => $this->language,
            ],
        );

        $this->repository->auth();
    }

    public function initUser(): void
    {
        /** @var TelegramUser $user */
        $user = $this->commandData->getMessage()->from;

        try {
            $this->user = $this->repository->user->findByTelegram($user->id);
        } catch (UserNotFound) {
            $request = CreateUserByTelegramRequest::from(
                [
                    'telegram_id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->firstName,
                    'lastname' => $user->lastName,
                    'language' => $this->language,
                ],
            );

            $this->user = $this->repository->user->createByTelegram($request);
        }
    }

    public function initTeam(): void
    {
        /** @var Chat $chat */
        $chat = $this->commandData->getChat();

        try {
            $this->team = $this->repository->team->findByTelegramId($chat->id);
        } catch (TeamNotFound) {
            $request = CreateTeamByTelegramRequest::from([
                'provider_id' => $chat->id,
                'type' => TeamTypeEnum::fromTelegramChatType($chat->type),
                'title' => $chat->title ?? $chat->username ??
                        implode(' ', array_filter([$chat->firstName, $chat->lastName])),
                'language' => $this->language,
            ]);

            $this->team = $this->repository->team->createByTelegram($request);
        }
    }
}
