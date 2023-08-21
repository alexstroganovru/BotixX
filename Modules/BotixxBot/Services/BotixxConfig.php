<?php

declare(strict_types=1);

namespace Modules\BotixxBot\Services;

use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\Config\AbstractBotConfigForTelegram;

final class BotixxConfig extends AbstractBotConfigForTelegram
{
    public static function fromModel(Bot $bot): self
    {
        return new self(token: $bot->data->token);
    }

    public function getType(): BotTypeEnum
    {
        return BotTypeEnum::BOTIXX;
    }
}
