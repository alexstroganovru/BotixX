<?php

declare(strict_types=1);

namespace Modules\Bot\Commands;

use App\Enums\LanguageEnum;
use Modules\Bot\Commands\Traits\ChatActions;
use Modules\Bot\Commands\Traits\ChatMessage;
use Modules\Bot\Commands\Traits\ChatMessageReply;
use Modules\Bot\Commands\Traits\Keyboard;
use Modules\Bot\Contracts\Command\CommandContract;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply\ReplyMessageRequest;
use Modules\User\Data\User\CreateUserByTelegramRequest;
use Modules\UserTeam\Data\Team\CreateTeamByTelegramRequest;
use Modules\UserTeam\Enums\TeamTypeEnum;
use Telegram\Bot\Commands\Command;
use Telegram\Bot\Objects\Chat;
use Telegram\Bot\Objects\User;

abstract class AbstractCommand extends Command implements CommandContract
{
    use ChatActions;
    use ChatMessage;
    use ChatMessageReply;
    use Keyboard;

    protected BotContract $bot;

    public function handle(): void
    {
        $update = $this->getUpdate();

        logs()->info('StartedCommand');
        logs()->info('getUpdate', $update->toArray());

        /** @var User $user */
        $user = $update->getMessage()->from;

        /** @var Chat $chat */
        $chat = $update->getChat();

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
            'title' => $chat->title ?? $chat->username ?? implode(' ', array_filter([$chat->firstName, $chat->lastName])),
            'language' => $language,
        ]);

        $this->replyMessage(ReplyMessageRequest::from([
            'text' => 'All messages: \r\n '.json_encode($update->getMessage()->toArray(), JSON_THROW_ON_ERROR),
        ]));
        $this->replyMessage(ReplyMessageRequest::from(['text' => 'Type: '.$update->objectType()]));
        $this->replyMessage(ReplyMessageRequest::from([
            'text' => 'User: \r\n '.json_encode($userRequest->toArray(), JSON_THROW_ON_ERROR),
        ]));
        $this->replyMessage(ReplyMessageRequest::from([
            'text' => 'UserData: \r\n '.json_encode($user->toArray(), JSON_THROW_ON_ERROR),
        ]));
        $this->replyMessage(ReplyMessageRequest::from([
            'text' => 'Chat: \r\n '.json_encode($teamRequest->toArray(), JSON_THROW_ON_ERROR),
        ]));
        $this->replyMessage(ReplyMessageRequest::from([
            'text' => 'ChatData: \r\n '.json_encode($chat->toArray(), JSON_THROW_ON_ERROR),
        ]));

        $this->run();
    }
}
