<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Service\BotConfigContract;
use Modules\Bot\Contracts\Service\BotWebhookContract;
use Telegram\Bot\Api as TelegramClient;
use Telegram\Bot\Laravel\Facades\Telegram;

abstract class AbstractBot
{
    public readonly TelegramClient $client;

    public function __construct(
        private readonly BotConfigContract $config,
    ) {
        $botSlug = $this->config->getSlug();

        $this->client = Telegram::bot($botSlug);
    }

    abstract public static function default(): self;

    public function config(): BotConfigContract
    {
        return $this->config;
    }

    public function webhook(): BotWebhookContract
    {
        return new BotWebhook($this->client);
    }
}
