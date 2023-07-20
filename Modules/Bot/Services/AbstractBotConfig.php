<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\Bot\Contracts\Service\BotConfigContract;
use Modules\Bot\Enums\BotEnum;
use Modules\Bot\Enums\BotProviderEnum;

abstract class AbstractBotConfig implements BotConfigContract
{
    public function __construct(
        public readonly string $token,
        public string $webhook_url = '',
    ) {
        empty($this->webhook_url) && $this->webhook_url = $this->generateWebhookUrl();
    }

    abstract public function getBot(): BotEnum;

    abstract public function getProvider(): BotProviderEnum;

    public function getSlug(): string
    {
        return $this->getBot()->getSlug();
    }

    public function generateWebhookUrl(): string
    {
        return config('app.url').'/api/v1/bot/'.$this->token.'/webhook/';
    }

    public function commands(): array
    {
        return [
            // TODO: add default commands
        ];
    }

    public function toArray(): array
    {
        return [
            'token' => $this->token,
            'webhook_url' => $this->webhook_url,
            'commands' => $this->commands(),
        ];
    }
}
