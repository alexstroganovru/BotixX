<?php

declare(strict_types=1);

namespace Modules\Bot\Commands;

use App\Enums\LanguageEnum;
use Modules\Bot\Commands\Traits\ChatActions;
use Modules\Bot\Commands\Traits\ChatMessage;
use Modules\Bot\Commands\Traits\ChatMessageReply;
use Modules\Bot\Commands\Traits\Keyboard;
use Modules\Bot\Contracts\Command\CommandContract;
use Modules\Bot\Contracts\Service\BotCommandHandlerContract;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Repositories\BotRepository;
use Modules\Bot\Services\BotManager;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;
use Modules\User\Data\User\Provider\Telegram\CreateUserByTelegramRequest;
use Modules\UserTeam\Data\Team\Provider\Telegram\CreateTeamByTelegramRequest;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Telegram\Bot\Commands\Command;

abstract class AbstractCommand extends Command implements CommandContract
{
    use ChatActions;
    use ChatMessage;
    use ChatMessageReply;
    use Keyboard;

    protected BotContract $botService;

    protected BotCommandHandlerContract $botCommandHandler;

    public function handle(): void
    {
        $user = $this->getUpdate()->getMessage()->from;

        $chat = $this->getUpdate()->getChat();

        $language = LanguageEnum::fromSlug($user->languageCode);

        $userRequest = CreateUserByTelegramRequest::from([
            'telegram_id' => $user->id,
            'username' => $user->username,
            'name' => $user->firstName,
            'lastname' => $user->lastName,
            'language' => $language,
        ]);

        $teamRequest = CreateTeamByTelegramRequest::from([
            'provider_id' => $chat->id,
            'type' => TeamTypeEnum::fromTelegramChatType($chat->type),
            'title' => $chat->title ?? $chat->username ??
                    implode(' ', array_filter([$chat->firstName, $chat->lastName])),
            'language' => $language,
        ]);

        $this->replyMessage(
            ReplyMessageRequest::from([
                'text' => 'All messages: \r\n '.json_encode($this->getUpdate()->getMessage()->toArray()),
            ]),
        );
        $this->replyMessage(ReplyMessageRequest::from(['text' => 'Type: '.$this->getUpdate()->objectType()]));
        $this->replyMessage(
            ReplyMessageRequest::from(['text' => 'User: \r\n '.json_encode($userRequest->toArray())]),
        );
        $this->replyMessage(
            ReplyMessageRequest::from(['text' => 'UserData: \r\n '.json_encode($user->toArray())]),
        );
        $this->replyMessage(
            ReplyMessageRequest::from(['text' => 'Chat: \r\n '.json_encode($teamRequest->toArray())]),
        );
        $this->replyMessage(
            ReplyMessageRequest::from(['text' => 'ChatData: \r\n '.json_encode($chat->toArray())]),
        );

        $this->run();
    }

    public function init(): void
    {
        ! $this->botService && $this->botService = $this->getBotService();

        $this->botCommandHandler = $this->botService->commandHandler(data: $this->getUpdate());

        $this->botCommandHandler->init();
    }

    private function getBotService(): BotContract
    {
        $token = $this->getTelegram()->getAccessToken();

        $bot = (new BotRepository())->findByToken($token);

        return BotManager::bot($bot);
    }
}
