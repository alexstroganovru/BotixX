<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram\Traits;

use Modules\Bot\Entities\Bot\Bot;
use Telegram\Bot\Api as TelegramClient;

trait TelegramAction
{
    public function __construct(
        private readonly Bot $bot,
        private readonly TelegramClient $client,
    ) {
    }
}
