<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Provider;

use Modules\Bot\Entities\Bot\Bot;

interface BotProviderManagerContract
{
    public static function bot(Bot $bot): BotProviderContract;

    public static function factory(): BotProviderFactoryContract;
}
