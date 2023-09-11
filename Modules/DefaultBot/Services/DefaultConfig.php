<?php

declare(strict_types=1);

namespace Modules\DefaultBot\Services;

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\Provider\Telegram\AbstractTelegramConfig;

final class DefaultConfig extends AbstractTelegramConfig
{
    public static function fromModel(Bot $bot): self
    {
        return new self(
            token: $bot->data->token,
            commands: $bot->data->commands ?? [],
            callback_commands: $bot->data->callback_commands ?? []
        );
    }

    public function getType(): BotTypeEnum
    {
        return BotTypeEnum::DEFAULT;
    }
}
