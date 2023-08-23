<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Process;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotProcessHandlerContract;
use Modules\Bot\Entities\Bot\Bot;
use Telegram\Bot\Api as TelegramClient;

final class BotProcessHandler implements BotProcessHandlerContract
{
    use Traits\Team;
    use Traits\User;

    public function __construct(
        private readonly Bot $bot,
        private readonly TelegramClient $client,
        private readonly BaseBotRepositoryContract $repository,
    ) {
    }
}
