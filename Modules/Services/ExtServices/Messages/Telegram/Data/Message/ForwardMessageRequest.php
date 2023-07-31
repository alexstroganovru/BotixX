<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message;

use App\Data\BaseData;
use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\MessageRequestContract;

final class ForwardMessageRequest extends BaseData implements MessageRequestContract
{
    public function __construct(
        public readonly int|string $chat_id,
        public readonly int $from_chat_id,
        public readonly int $message_id,
        public readonly ?int $message_thread_id = null,
        public readonly ?bool $disable_notification = null,
        public readonly ?bool $protect_content = null,
    ) {
    }
}
