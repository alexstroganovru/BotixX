<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram\Action;

use AlexStroganovRu\TelegramBotCallbackCommands\CallbackCommandsManager;
use AlexStroganovRu\TelegramBotDialogs\DialogManager;
use AlexStroganovRu\TelegramBotDialogs\Storages\Store as TelegramDialogStore;
use InvalidArgumentException;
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

        try {
            $update->isType('callback_query') &&
            ! empty($this->bot->config->callback_commands) &&
            $this->makeCallbackCommandsManager()->callbackCommandsHandler($update);
        } catch (InvalidArgumentException) {
            $this->client->answerCallbackQuery([
                'callback_query_id' => $update->callbackQuery->id,
                'text' => __('bot.command.callback.error'),
            ]);
        }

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
        return new DialogManager($this->client, store: $store);
    }

    private function makeCallbackCommandsManager(): CallbackCommandsManager
    {
        return new CallbackCommandsManager($this->client, commands: $this->bot->config->callback_commands);
    }
}
