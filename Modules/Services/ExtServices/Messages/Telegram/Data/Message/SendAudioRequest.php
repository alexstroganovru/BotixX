<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message;

use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\MessageRequestContract;
use Spatie\LaravelData\Data;
use Telegram\Bot\FileUpload\InputFile;

final class SendAudioRequest extends Data implements MessageRequestContract
{
    public function __construct(
        public readonly int|string $chat_id,
        public readonly string|InputFile $audio,
        public readonly ?int $reply_to_message_id = null,
        public readonly ?int $message_thread_id = null,
        public readonly ?string $caption = null,
        public readonly ?string $parse_mode = null,
        public readonly ?array $caption_entities = null,
        public readonly ?int $duration = null,
        public readonly ?string $performer = null,
        public readonly ?string $title = null,
        public readonly null|InputFile|string $thumb = null,
        public readonly ?bool $disable_notification = null,
        public readonly ?bool $protect_content = null,
        public readonly ?bool $allow_sending_without_reply = null,
        public readonly ?string $reply_markup = null,
    ) {
    }
}
