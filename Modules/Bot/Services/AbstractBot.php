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
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Update;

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

    public function commandHandler(Update $data): BotCommandHandlerContract
    {
        return new BotCommandHandler($this->bot, $this->client, $this->repository, $data);
    }

    public function webhook(): BotWebhookContract
    {
        return new BotWebhook($this->bot, $this->client);
    }

    private function makeClient(): TelegramClient
    {
        $telegram = new TelegramClient(token: $this->bot->config->token);

        $commands = Telegram::parseBotCommands($this->bot->config->commands ?? []);

        $telegram->addCommands($commands);

        return $telegram;
    }
}
