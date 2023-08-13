<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Message\Reply;

use App\Data\BaseData;
use Modules\Services\ExtServices\Messages\Telegram\Contract\Data\ReplyByMessageRequestContract;
use Telegram\Bot\Keyboard\Keyboard as TelegramKeyboard;

final class ReplyLocationRequest extends BaseData implements ReplyByMessageRequestContract
{
    public function __construct(
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly ?int $reply_to_message_id = null,
        public readonly ?int $message_thread_id = null,
        public readonly ?float $horizontal_accuracy = null,
        public readonly ?int $live_period = null,
        public readonly ?int $heading = null,
        public readonly ?int $proximity_alert_radius = null,
        public readonly ?bool $disable_notification = null,
        public readonly ?bool $protect_content = null,
        public readonly ?bool $allow_sending_without_reply = null,
        public readonly ?TelegramKeyboard $reply_markup = null,
    ) {
    }
}
