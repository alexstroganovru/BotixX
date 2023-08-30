<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\Command\BotCommandHandlerContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderContract;
use Modules\Bot\Entities\Bot\Bot;

interface BotContract
{
    public function getBot(): Bot;

    // ---

    public function repository(): BaseBotRepositoryContract;

    public function provider(): BotProviderContract;

    public function commandHandler(): BotCommandHandlerContract;
}
