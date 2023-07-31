<?php

declare(strict_types=1);

namespace Modules\Bot\Services;

use Modules\ArtBot\Contracts\Repository\ArtBotRepositoryContract;
use Modules\ArtBot\Services\ArtBot;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Contracts\Service\BotFactoryContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Exceptions\BotNotInitProviderException;
use Modules\BotixxBot\Contracts\Repository\BotixxBotRepositoryContract;
use Modules\BotixxBot\Services\BotixxBot;
use Modules\DefaultBot\Contracts\Repository\DefaultBotRepositoryContract;
use Modules\DefaultBot\Services\DefaultBot;

final class BotFactory implements BotFactoryContract
{
    private Bot $bot;

    public function withModel(Bot $bot): self
    {
        $this->bot = $bot;

        return $this;
    }

    public function make(): BotContract
    {
        return match ($this->bot->provider) {
            BotProviderEnum::TELEGRAM => $this->byTelegram(),
            default => throw new BotNotInitProviderException(),
        };
    }

    private function byTelegram(): BotContract
    {
        return match ($this->bot->type) {
            BotTypeEnum::ART_BOT => new ArtBot(
                bot: $this->bot,
                repository: app()->make(ArtBotRepositoryContract::class),
            ),
            BotTypeEnum::BOTIXX => new BotixxBot(
                bot: $this->bot,
                repository: app()->make(BotixxBotRepositoryContract::class),
            ),
            default => new DefaultBot(
                bot: $this->bot,
                repository: app()->make(DefaultBotRepositoryContract::class),
            ),
        };
    }
}
