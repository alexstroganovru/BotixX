<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotWebhookContract;
use Modules\Bot\Data\Model\Bot\AddBotLogRequest;
use Modules\Bot\Data\WebhookInfoData;
use Modules\Bot\Entities\Bot\Bot;
use Telegram\Bot\Api as TelegramClient;

final readonly class BotWebhook implements BotWebhookContract
{
    public function __construct(
        private Bot $bot,
        private TelegramClient $client,
        private BaseBotRepositoryContract $repository,
    ) {
    }

    public function handle(): void
    {
        $data = $this->client->commandsHandler(webhook: true);

        $data = is_array($data) ? $data : $data->toArray();

        ! empty($data) && $this->addLog($data);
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

    private function addLog(array $data): void
    {
        $request = AddBotLogRequest::from(['data' => $data]);

        $this->repository->bot()->addLog($this->bot, $request);
    }
}
