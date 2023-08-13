<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply;

use App\Data\BaseData;
use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\ReplyByMessageRequestContract;
use Telegram\Bot\FileUpload\InputFile;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

final class ReplyDocumentRequest extends BaseData implements ReplyByMessageRequestContract
{
    public function __construct(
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
