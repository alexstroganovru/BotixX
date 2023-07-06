<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services;

use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\Bot\Contracts\BotContract;
use Modules\Bot\Services\AbstractBot;

final class ArtBot extends AbstractBot implements BotContract
{
    public static function default(): self
    {
        $config = ArtBotRepository::getConfig();

        return new self(config: $config);
    }

    //
}
