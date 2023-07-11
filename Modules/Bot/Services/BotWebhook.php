<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\BotWebhookContract;
use Telegram\Bot\Api as TelegramClient;

final class BotWebhook implements BotWebhookContract
{
    public function __construct(
        private readonly TelegramClient $client,
    ) {
    }

    public function handle(): void
    {
        $this->client->getWebhookUpdate();
    }

    public function set(string $url): void
    {
        $this->client->setWebhook(['url' => $url]);
    }
}