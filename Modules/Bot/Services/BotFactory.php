<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\ArtBot\Services\ArtBot;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Contracts\Service\BotFactoryContract;
use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Exceptions\BotNotInitException;

final class BotFactory implements BotFactoryContract
{
    private BotEnum $bot;

    public function withEnum(BotEnum $bot): self
    {
        $this->bot = $bot;

        return $this;
    }

    public function make(): BotContract
    {
        return match ($this->bot) {
            BotEnum::ART_BOT => ArtBot::default(),
            default => throw new BotNotInitException(),
        };
    }
}
