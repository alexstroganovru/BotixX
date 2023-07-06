<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services;

use Modules\ArtBot\Repositories\ArtBotRepository;
use Modules\Bot\Contracts\BotConfigContract;
use Modules\Bot\Contracts\BotContract;

final readonly class ArtBot implements BotContract
{
    public function __construct(
        private BotConfigContract $config,
    ) {
    }

    public static function default(): self
    {
        $config = ArtBotRepository::getConfig();

        return new self(config: $config);
    }

    public function config(): BotConfigContract
    {
        return $this->config;
    }

    public function webhook(): void
    {
    }
}
