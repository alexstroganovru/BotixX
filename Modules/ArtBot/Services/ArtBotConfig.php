<?php

declare(strict_types=1);

namespace Modules\ArtBot\Services;

use Modules\ArtBot\Commands\Base\StartCommand;
use Modules\ArtBot\Commands\Chats\ChatsCommand;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Enums\Bot\BotTypeEnum;
use Modules\Bot\Services\Config\AbstractBotConfigForTelegram;

final class ArtBotConfig extends AbstractBotConfigForTelegram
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
