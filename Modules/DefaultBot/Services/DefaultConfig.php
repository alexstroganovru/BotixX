<?php

declare(strict_types=1);

namespace Modules\DefaultBot\Services;

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\Config\AbstractBotConfigForTelegram;

final class DefaultConfig extends AbstractBotConfigForTelegram
{
    public static function fromModel(Bot $bot): self
    {
        return new self(
            token: $bot->data->token,
            commands: $bot->data->commands ?? []
        );
    }

    public function getType(): BotTypeEnum
    {
        return BotTypeEnum::DEFAULT;
    }
}
