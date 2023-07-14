<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services;

use Modules\ArtBot\Commands\StartCommand;
use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Enums\BotProviderEnum;
use Modules\Bot\Services\AbstractBotConfig;

final class ArtBotConfig extends AbstractBotConfig
{
    public function getBot(): BotEnum
    {
        return BotEnum::ART_BOT;
    }

    public function getProvider(): BotProviderEnum
    {
        return BotProviderEnum::TELEGRAM;
    }

    public function commands(): array
    {
        return [
            StartCommand::class,
            'midJourney',
        ];
    }
}
