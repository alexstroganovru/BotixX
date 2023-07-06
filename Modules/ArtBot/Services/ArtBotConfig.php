<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services;

use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Services\AbstractBotConfig;

final class ArtBotConfig extends AbstractBotConfig
{
    public function getBot(): BotEnum
    {
        return BotEnum::ART_BOT;
    }

    public function commands(): array
    {
        return [
        ];
    }
}
