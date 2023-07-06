<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\ArtBot\Services\ArtBot;
use Modules\Bot\Contracts\BotContract;
use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Exceptions\BotNotInitException;

final class BotFactory
{
    private BotEnum $bot;

    public function withBot(BotEnum $bot): self
    {
        $this->bot = $bot;

        return $this;
    }

    public function make(): BotContract
    {
        return match ($this->bot) {
            BotEnum::ART_BOT => new ArtBot(
                config: ArtBotRepository::getConfig()
            ),
            default => throw new BotNotInitException(),
        };
    }
}
