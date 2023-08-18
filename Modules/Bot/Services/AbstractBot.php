<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotActionsContract;
use Modules\Bot\Contracts\Service\BotCommandHandlerContract;
use Modules\Bot\Contracts\Service\BotProcessHandlerContract;
use Modules\Bot\Contracts\Service\BotWebhookContract;
use Modules\Bot\Entities\Bot\Bot;
use Telegram\Bot\Api as TelegramClient;

abstract class AbstractBot
{
    public readonly TelegramClient $client;

    public function __construct(
        private readonly Bot $bot,
        private readonly BaseBotRepositoryContract $repository,
    ) {
        $this->client = $this->makeClient();
    }

    public function getBotEntity(): Bot
    {
        return $this->bot;
    }

    public function actions(): BotActionsContract
    {
        return new BotActions($this->bot, $this->client, $this->repository);
    }

    public function processHandler(): BotProcessHandlerContract
    {
        return new BotProcessHandler($this->bot, $this->client, $this->repository);
    }

    public function commandHandler(): BotCommandHandlerContract
    {
        return new BotCommandHandler($this->bot, $this->client, $this->repository);
    }

    public function webhook(): BotWebhookContract
    {
        return new BotWebhook($this->bot, $this->client);
    }

    private function makeClient(): TelegramClient
    {
        $telegram = new TelegramClient(token: $this->bot->config->token);

        if (! empty($commands = $this->bot->config->commands ?? [])) {
            foreach ($commands as $command) {
                $telegram->addCommand($command);
            }
        }

        return $telegram;
    }
}
