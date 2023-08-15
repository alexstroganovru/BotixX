<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services;

use Modules\ArtBot\Commands\Base\ChatsCommand;
use Modules\ArtBot\Commands\Base\StartCommand;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\Providers\AbstractTelegramBotConfig;

final class ArtBotConfig extends AbstractTelegramBotConfig
{
    public static function fromModel(Bot $bot): self
    {
        return new self(token: $bot->data->token);
    }

    public function getType(): BotTypeEnum
    {
        return BotTypeEnum::ART_BOT;
    }

    public function commands(): array
    {
        return [
            StartCommand::class,
            ChatsCommand::class,
        ];
    }
}
