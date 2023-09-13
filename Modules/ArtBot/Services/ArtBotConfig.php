<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services;

use Modules\ArtBot\Commands\ChatsCommand;
use Modules\ArtBot\Commands\StartCommand;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\Provider\Telegram\AbstractTelegramConfig;

final class ArtBotConfig extends AbstractTelegramConfig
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
            callback_commands: ($bot->data->callback_commands ?? []),
        );
    }

    public function getType(): BotTypeEnum
    {
        return BotTypeEnum::ART_BOT;
    }
}
