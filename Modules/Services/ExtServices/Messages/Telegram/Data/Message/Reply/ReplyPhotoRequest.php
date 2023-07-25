<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply;

use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\ReplyByMessageRequestContract;
use Spatie\LaravelData\Data;
use Telegram\Bot\FileUpload\InputFile;

final class ReplyPhotoRequest extends Data implements ReplyByMessageRequestContract
{
    public function __construct(
        public readonly string|InputFile $photo,
        public readonly ?int $reply_to_message_id = null,
        public readonly ?int $message_thread_id = null,
        public readonly ?string $caption = null,
        public readonly ?string $parse_mode = null,
        public readonly ?array $caption_entities = null,
        public readonly ?bool $has_spoiler = null,
        public readonly ?bool $disable_notification = null,
        public readonly ?bool $protect_content = null,
        public readonly ?bool $allow_sending_without_reply = null,
        public readonly ?string $reply_markup = null,
    ) {
    }
}
