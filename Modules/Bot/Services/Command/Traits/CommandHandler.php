<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Command\Traits;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderContract;
use Modules\Bot\Entities\Bot\Bot;

trait CommandHandler
{
    public function __construct(
        private readonly Bot $bot,
        private readonly BotProviderContract $provider,
        private readonly BaseBotRepositoryContract $repository,
    ) {
    }

    // ---

    public function getBot(): Bot
    {
        return $this->bot;
    }

    public function provider(): BotProviderContract
    {
        return $this->provider;
    }

    public function repository(): BaseBotRepositoryContract
    {
        return $this->repository;
    }
}
