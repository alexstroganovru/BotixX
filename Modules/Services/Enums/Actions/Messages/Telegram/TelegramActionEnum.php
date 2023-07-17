<?php

declare(strict_types=1);

namespace Modules\Services\Enums\Actions\Messages\Telegram;

use InvalidArgumentException;

enum TelegramActionEnum: int
{
    case GET_USER_INFO = 0;
    case GET_CHAT_INFO = 1;
    case GET_CHAT_MESSAGES = 2;
    case GET_CHAT_PARTICIPANTS = 3;
    case SEND_MESSAGE = 4;
    case EDIT_MESSAGE = 5;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'user_info', 'get_user_info' => self::GET_USER_INFO,
            'chat_info', 'get_chat_info' => self::GET_CHAT_INFO,
            'chat_messages', 'get_chat_messages' => self::GET_CHAT_MESSAGES,
            'chat_participants', 'get_chat_participants' => self::GET_CHAT_PARTICIPANTS,
            'send_message' => self::SEND_MESSAGE,
            'edit_message' => self::EDIT_MESSAGE,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::GET_USER_INFO => 'get_user_info',
            self::GET_CHAT_INFO => 'get_chat_info',
            self::GET_CHAT_MESSAGES => 'get_chat_messages',
            self::GET_CHAT_PARTICIPANTS => 'get_chat_participants',
            self::SEND_MESSAGE => 'send_message',
            self::EDIT_MESSAGE => 'edit_message',
            default => throw new InvalidArgumentException(),
        };
    }
}
