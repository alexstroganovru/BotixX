<?php

declare(strict_types=1);

namespace Modules\ArtBot\Repositories;

use App\Repositories\BaseRepository;
use Modules\ArtBot\Contracts\Repository\ArtBotRepositoryContract;
use Modules\ArtBot\Services\ArtBotConfig;

final readonly class ArtBotRepository extends BaseRepository implements ArtBotRepositoryContract
{
    public static function getToken(): string
    {
        return config('art_bot.token', 'token');
    }

    public static function getConfig(): ArtBotConfig
    {
        return new ArtBotConfig(token: self::getToken());
    }
}
