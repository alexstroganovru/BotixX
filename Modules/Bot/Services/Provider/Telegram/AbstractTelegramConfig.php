<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider\Telegram;

use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\AbstractBotConfig;

abstract class AbstractTelegramConfig extends AbstractBotConfig
{
    protected array $default_commands = [];

    protected array $default_callback_commands = [];

    public function __construct(
        public readonly string $token,
        public array $commands = [],
        public array $callback_commands = [],
        public string $webhook_url = '',
    ) {
        empty($this->webhook_url) && $this->webhook_url = $this->generateWebhookUrl();

        $this->commands = array_merge($this->default_commands, $this->commands);
        $this->callback_commands = array_merge($this->default_callback_commands, $this->callback_commands);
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

    public function callbackCommands(): array
    {
        return $this->callback_commands;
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
