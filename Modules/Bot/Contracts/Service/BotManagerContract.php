<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Enums\BotEnum;

interface BotManagerContract
{
    public static function bot(BotEnum $bot): BotContract;

    public static function factory(): BotFactoryContract;
}
