<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Providers;

use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\AbstractBotConfig;

abstract class AbstractTelegramBotConfig extends AbstractBotConfig
{
    public function __construct(
        public readonly string $token,
        public readonly array $commands = [],
        public string $webhook_url = '',
    ) {
        empty($this->webhook_url) && $this->webhook_url = $this->generateWebhookUrl();
    }

    public function getProvider(): BotProviderEnum
    {
        return BotProviderEnum::TELEGRAM;
    }

    abstract public function getType(): BotTypeEnum;

    public function commands(): array
    {
        return $this->commands;
    }

    public function toArray(): array
    {
        return [
            'token' => $this->token,
            'webhook_url' => $this->webhook_url,
            'commands' => $this->commands(),
        ];
    }

    public function generateWebhookUrl(): string
    {
        return sprintf('%s/telegram/%s', config('app.url'), $this->token);
    }
}
