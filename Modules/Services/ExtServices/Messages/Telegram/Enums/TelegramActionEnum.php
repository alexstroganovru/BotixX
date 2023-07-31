<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Enums;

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
            'get_user_info', 'getUserInfo' => self::GET_USER_INFO,
            'get_chat_info', 'getChatInfo', => self::GET_CHAT_INFO,
            'get_chat_messages', 'chat_messages',
            'chatMessages', 'getChatMessages' => self::GET_CHAT_MESSAGES,
            'get_chat_participants', 'chat_participants',
            'chatParticipants', 'getChatParticipants' => self::GET_CHAT_PARTICIPANTS,
            'send_message_to_chat', 'send_message', 'sendMessage' => self::SEND_MESSAGE,
            'edit_message_in_chat', 'edit_message', 'editMessage' => self::EDIT_MESSAGE,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::GET_USER_INFO => 'getUserInfo',
            self::GET_CHAT_INFO => 'getChatInfo',
            self::GET_CHAT_MESSAGES => 'getChatMessages',
            self::GET_CHAT_PARTICIPANTS => 'getChatParticipants',
            self::SEND_MESSAGE => 'sendMessage',
            self::EDIT_MESSAGE => 'editMessage',
            default => throw new InvalidArgumentException(),
        };
    }
}
