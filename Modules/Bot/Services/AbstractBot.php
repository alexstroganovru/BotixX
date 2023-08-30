<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\Command\BotCommandHandlerContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Services\Command\BotCommandHandler;
use Modules\Bot\Services\Provider\BotProviderManager;

abstract class AbstractBot
{
    private readonly BotProviderContract $provider;

    public function __construct(
        private readonly Bot $bot,
        private readonly BaseBotRepositoryContract $repository,
    ) {
        $this->provider = BotProviderManager::bot($this->bot);
    }

    public function getBot(): Bot
    {
        return $this->bot;
    }

    public function repository(): BaseBotRepositoryContract
    {
        return $this->repository;
    }

    public function provider(): BotProviderContract
    {
        return $this->provider;
    }

    public function commandHandler(): BotCommandHandlerContract
    {
        return new BotCommandHandler($this->getBot(), $this->provider(), $this->repository());
    }
}
