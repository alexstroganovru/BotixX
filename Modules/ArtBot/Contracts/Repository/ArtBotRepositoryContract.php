<?php

declare(strict_types=1);

namespace Modules\ArtBot\Contracts\Repository;

use Modules\ArtBot\Services\ArtBotConfig;

interface ArtBotRepositoryContract
{
    public static function getToken(): string;

    public static function getConfig(): ArtBotConfig;
}
