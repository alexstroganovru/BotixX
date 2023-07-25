<?php

declare(strict_types=1);

namespace Modules\ArtBot\Contracts\Repository;

use Modules\Bot\Contracts\Service\BotConfigContract;

interface ArtBotRepositoryContract
{
    public static function getToken(): string;

    public static function getConfig(): BotConfigContract;
}
