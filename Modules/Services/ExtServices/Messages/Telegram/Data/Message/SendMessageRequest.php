<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message;

use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\MessageRequestContract;
use Spatie\LaravelData\Data;

final class SendMessageRequest extends Data implements MessageRequestContract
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
        public readonly ?array $reply_markup = null,
    ) {
    }
}
