<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider;

use Modules\Bot\Contracts\Service\Provider\BotProviderContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderFactoryContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderManagerContract;
use Modules\Bot\Entities\Bot\Bot;

final class BotProviderManager implements BotProviderManagerContract
{
    public static function bot(Bot $bot): BotProviderContract
    {
        return self::factory()
            ->withModel($bot)
            ->make();
    }

    public static function factory(): BotProviderFactoryContract
    {
        return new BotProviderFactory();
    }
}
