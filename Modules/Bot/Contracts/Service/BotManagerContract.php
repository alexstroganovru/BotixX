<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Entities\Bot\Bot;

interface BotManagerContract
{
    public static function bot(Bot $bot): BotContract;

    public static function factory(): BotFactoryContract;
}
