<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\BotContract;
use Modules\Bot\Contracts\BotHubContract;
use Modules\Bot\Enums\BotEnum;

final class BotHub implements BotHubContract
{
    public static function bot(BotEnum $bot): BotContract
    {
        return self::factory()
            ->withModel($bot)
            ->make();
    }

    public static function factory(): BotFactory
    {
        return new BotFactory();
    }
}
