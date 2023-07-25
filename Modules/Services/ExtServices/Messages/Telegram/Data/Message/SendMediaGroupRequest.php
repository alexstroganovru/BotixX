<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message;

use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\MessageRequestContract;
use Spatie\LaravelData\Data;

final class SendMediaGroupRequest extends Data implements MessageRequestContract
{
    public function __construct(
        public readonly int|string $chat_id,
        public readonly array $media,
        public readonly ?int $reply_to_message_id = null,
        public readonly ?int $message_thread_id = null,
        public readonly ?bool $disable_notification = null,
        public readonly ?bool $allow_sending_without_reply = null,
        public readonly ?bool $protect_content = null,
    ) {
    }
}
