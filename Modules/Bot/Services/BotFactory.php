<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\ArtBot\Services\ArtBot;
use Modules\Bot\Contracts\BotContract;
use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Exceptions\BotNotInitException;

final class BotFactory
{
    private BotEnum $bot;

    public function withModel(BotEnum $bot): self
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
