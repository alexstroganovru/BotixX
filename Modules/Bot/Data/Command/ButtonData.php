<?php

declare(strict_types=1);

namespace Modules\Bot\Data\Command;

use App\Data\BaseData;

final class ButtonData extends BaseData
{
    public function __construct(
        public string $text,
        public ?string $url = null,
        public ?array $login_url = null,
        public ?string $callback_data = null,
        public ?string $switch_inline_query = null,
        public ?string $switch_inline_query_current_chat = null,
        public ?string $callback_game = null,
        public ?bool $pay = null,
    ) {
    }
}
