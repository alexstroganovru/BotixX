<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram\Action;

use Modules\Bot\Contracts\Service\Provider\Action\BotChatsActionContract;
use Modules\Bot\Services\Provider\Telegram\Traits\TelegramAction;
use Telegram\Bot\Objects\ChatMember;

final readonly class TelegramChatsAction implements BotChatsActionContract
{
    use TelegramAction;

    public function getParticipants(int|string $chat_id): array
    {
        return [];
    }

    /**
     * @return ChatMember[]
     */
    public function getAdmins(int|string $chat_id): array
    {
        return $this->client->getChatAdministrators(['chat_id' => $chat_id]);
    }

    public function getParticipant(int|string $chat_id, int $user_id): ChatMember
    {
        return $this->client->getChatMember(['chat_id' => $chat_id, 'user_id' => $user_id]);
    }
}
