<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram;

use Modules\Bot\Contracts\Service\Provider\Action\BotChatsActionContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotCommandsActionContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotMessagingActionContract;
use Modules\Bot\Contracts\Service\Provider\Action\BotWebhookActionContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Repositories\BotRepository;
use Modules\Bot\Services\Provider\Telegram\Action\TelegramChatsAction;
use Modules\Bot\Services\Provider\Telegram\Action\TelegramCommandsAction;
use Modules\Bot\Services\Provider\Telegram\Action\TelegramMessagingAction;
use Modules\Bot\Services\Provider\Telegram\Action\TelegramWebhookAction;
use Telegram\Bot\Api as TelegramClient;

final readonly class TelegramBotProvider implements BotProviderContract
{
    private TelegramClient $client;

    public function __construct(private Bot $bot)
    {
        $this->client = $this->makeClient();
    }

    public function getBot(): Bot
    {
        return $this->bot;
    }

    public function getClient(): TelegramClient
    {
        return $this->client;
    }

    public function commands(): BotCommandsActionContract
    {
        return new TelegramCommandsAction($this->getBot(), $this->getClient());
    }

    public function chats(): BotChatsActionContract
    {
        return new TelegramChatsAction($this->getBot(), $this->getClient());
    }

    public function messaging(): BotMessagingActionContract
    {
        return new TelegramMessagingAction($this->getBot(), $this->getClient());
    }

    public function webhook(): BotWebhookActionContract
    {
        return new TelegramWebhookAction($this->getBot(), $this->getClient());
    }

    private function makeClient(): TelegramClient
    {
        $telegram = new TelegramClient(token: $this->bot->config->token);

        $commands = $this->makeCommandsData();

        ! empty($commands) && $telegram->addCommands($commands);

        return $telegram;
    }

    private function makeCommandsData(): array
    {
        $defaultCommands = array_merge(BotRepository::getCommandList(), $this->bot->config->commands ?? []);

        $commands = [];

        foreach ($defaultCommands as $command) {
            if (! class_exists($command)) {
                $sharedCommand = BotRepository::getSharedCommand($command);
                ! empty($sharedCommand) && $commands[] = $sharedCommand;

                $groupCommand = BotRepository::getGroupCommand($command);
                is_array($groupCommand) && $commands = [...$commands, ...$groupCommand];

                continue;
            }

            $commands[] = $command;
        }

        return $commands;
    }
}
