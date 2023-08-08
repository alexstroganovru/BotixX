<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message;

use App\Data\BaseData;
use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\DeleteMessageRequestContract;

final class DeleteMessageRequest extends BaseData implements DeleteMessageRequestContract
{
    public function __construct(
        public readonly int|string $chat_id,
        public readonly int $message_id,
    ) {
    }
}
