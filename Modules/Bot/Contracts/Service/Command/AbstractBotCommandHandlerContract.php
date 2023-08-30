<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Command;

use Modules\Bot\Contracts\Repository\BaseBotRepositoryContract;
use Modules\Bot\Contracts\Service\Provider\BotProviderContract;
use Modules\Bot\Entities\Bot\Bot;

interface AbstractBotCommandHandlerContract
{
    public function getBot(): Bot;

    public function provider(): BotProviderContract;

    public function repository(): BaseBotRepositoryContract;
}
