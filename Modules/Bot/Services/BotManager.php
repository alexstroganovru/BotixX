<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Contracts\Service\BotFactoryContract;
use Modules\Bot\Contracts\Service\BotManagerContract;
use Modules\Bot\Entities\Bot\Bot;

final class BotManager implements BotManagerContract
{
    public static function bot(Bot $bot): BotContract
    {
        return self::factory()
            ->withModel($bot)
            ->make();
    }

    public static function factory(): BotFactoryContract
    {
        return new BotFactory();
    }
}
