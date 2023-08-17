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
    protected array $default_commands = [
        StartCommand::class,
        ChatsCommand::class,
    ];

    public static function fromModel(Bot $bot): self
    {
        return new self(
            token: $bot->data->token,
            commands: ($bot->data->commands ?? []),
        );
    }

    public function getType(): BotTypeEnum
    {
        return BotTypeEnum::ART_BOT;
    }
}
