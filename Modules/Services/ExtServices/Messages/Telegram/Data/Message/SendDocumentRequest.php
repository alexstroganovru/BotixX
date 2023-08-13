<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message;

use App\Data\BaseData;
use Modules\Bot\Contracts\Data\Job\Bot\Messaging\MessageRequestContract;
use Telegram\Bot\FileUpload\InputFile;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

final class SendDocumentRequest extends BaseData implements MessageRequestContract
{
    public function __construct(
        public readonly int|string $chat_id,
        public readonly string|InputFile $document,
        public readonly null|string|InputFile $thumb = null,
        public readonly ?int $reply_to_message_id = null,
        public readonly ?int $thread_message_id = null,
        public readonly ?string $caption = null,
        public readonly ?string $parse_mode = null,
        public readonly ?array $caption_entities = null,
        public readonly ?bool $disable_content_type_detection = null,
        public readonly ?bool $disable_notification = null,
        public readonly ?bool $protect_content = null,
        public readonly ?bool $allow_sending_without_reply = null,
        public readonly ?TelegramKeyboard $reply_markup = null,
    ) {
    }
}
