<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Messages\Telegram\Data\Dialog;

use App\Data\BaseData;
use Modules\Bot\Contracts\Data\Job\Bot\Dialoging\OpenDialogRequestContract;
use Modules\Bot\Contracts\Dialog\DialogContract;

final class OpenDialogRequest extends BaseData implements OpenDialogRequestContract
{
    /** @param  class-string<DialogContract>  $dialog */
    public function __construct(
        public readonly int|string $chat_id,
        public readonly string $dialog,
    ) {
    }
}
