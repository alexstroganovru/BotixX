<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Service\BotWebhookContract;
use Modules\Bot\Data\WebhookInfoData;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Jobs\AddLogToBot;
use Telegram\Bot\Api as TelegramClient;

final readonly class BotWebhook implements BotWebhookContract
{
    public function __construct(
        private Bot $bot,
        private TelegramClient $client,
    ) {
    }

    public function handle(): void
    {
        $data = $this->client->commandsHandler(webhook: true);

        AddLogToBot::dispatch(bot: $this->bot, data: (is_array($data) ? $data : $data->toArray()));
    }

    public function info(): WebhookInfoData
    {
        $response = $this->client->getWebhookInfo();

        return WebhookInfoData::from($response->toArray());
    }

    public function set(string $url): void
    {
        $this->client->setWebhook(['url' => $url]);
    }

    public function delete(): void
    {
        $this->client->deleteWebhook();
    }
}
