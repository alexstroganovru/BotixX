<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Provider;

use Modules\Bot\Contracts\Service\Provider\BotProviderContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderFactoryContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Exceptions\BotNotInitProvider;
use Modules\Bot\Services\Provider\Telegram\TelegramBotProvider;

final class BotProviderFactory implements BotProviderFactoryContract
{
    private Bot $bot;

    public function withModel(Bot $bot): self
    {
        $this->bot = $bot;

        return $this;
    }

    public function make(): BotProviderContract
    {
        return match ($this->bot->provider) {
            BotProviderEnum::TELEGRAM => new TelegramBotProvider($this->bot),
            default => throw new BotNotInitProvider(),
        };
    }
}
