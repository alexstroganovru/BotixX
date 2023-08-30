<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram\Action;

use KootLabs\TelegramBotDialogs\DialogManager;
use KootLabs\TelegramBotDialogs\Storages\Store as TelegramDialogStore;
use Modules\Bot\Contracts\Service\Provider\Action\BotWebhookActionContract;
use Modules\Bot\Data\WebhookInfoData;
use Modules\Bot\Jobs\AddLogToBot;
use Modules\Bot\Services\Provider\Telegram\Traits\TelegramAction;

final readonly class TelegramWebhookAction implements BotWebhookActionContract
{
    use TelegramAction;

    private DialogManager $dialogService;

    public function handle(): void
    {
        $update = $this->client->commandsHandler(webhook: true);

        AddLogToBot::dispatch($this->bot, $update->toArray());

        ! empty($this->dialogService) &&
        $this->dialogService->exists($update) &&
        $this->dialogService->proceed($update);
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

    public function setDialogStore(TelegramDialogStore $store): self
    {
        $this->dialogService = $this->makeDialogManager($store);

        return $this;
    }

    private function makeDialogManager(TelegramDialogStore $store): DialogManager
    {
        return new DialogManager($this->client, $store);
    }
}
