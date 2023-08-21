<?php

declare(strict_types=1);

namespace Modules\Bot\Services\Action;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\BotActionsContract;
use Modules\Bot\Entities\Bot\Bot;
use Telegram\Bot\Api as TelegramClient;

final readonly class BotActions implements BotActionsContract
{
    use Traits\MenuCommands;
    use Traits\Messaging;

    public function __construct(
        private Bot $bot,
        private TelegramClient $client,
        private BaseBotRepositoryContract $repository,
    ) {
    }
}
