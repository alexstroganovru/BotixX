<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\ArtBot\Services\ArtBotService;
use Modules\Bot\Contracts\BotFactoryContract;
use Modules\Bot\Contracts\BotServiceContract;
use Modules\Bot\Enums\BotsEnum;
use Modules\Bot\Exceptions\BotNotInitException;

final class BotService implements BotServiceContract
{
    public function __construct(
        private BotsEnum $bot = BotsEnum::ART_BOT,
    ) {
    }

    public function setBot(BotsEnum $bot): self
    {
        $this->bot = $bot;

        return $this;
    }

    public function factory(): BotFactoryContract
    {
        return match ($this->bot) {
            BotsEnum::ART_BOT => new ArtBotService(
                config: ArtBotRepository::getConfig()
            ),
            default => throw new BotNotInitException(),
        };
    }
}
