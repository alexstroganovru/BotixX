<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message;

use App\Data\BaseData;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\SendMessageRequestContract;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

final class SendMessageRequest extends BaseData implements SendMessageRequestContract
{
    public function __construct(
        public readonly int|string $chat_id,
        public readonly string $text,
        public readonly ?int $reply_to_message_id = null,
        public readonly ?int $message_thread_id = null,
        public readonly ?string $parse_mode = null,
        public readonly ?bool $disable_web_page_preview = null,
        public readonly ?bool $disable_notification = null,
        public readonly ?bool $allow_sending_without_reply = null,
        public readonly ?bool $protect_content = null,
        public readonly ?TelegramKeyboard $reply_markup = null,
    ) {
    }
}
