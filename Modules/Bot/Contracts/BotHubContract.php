<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts;

use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Services\BotFactory;

interface BotHubContract
{
    public static function bot(BotEnum $bot): BotContract;

    public static function factory(): BotFactory;
}
