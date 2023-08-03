<?php

declare(strict_types=1);

namespace Modules\Bot\Jobs\Bot;

use App\Jobs\AbstractJob;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Exceptions\Job\BotServiceNotInit;
use Modules\Bot\Services\BotManager;

abstract class AbstractBotJob extends AbstractJob
{
    private readonly Bot $bot;

    protected function getBotService(): BotContract
    {
        ! isset($this->bot) && throw new BotServiceNotInit();

        return BotManager::bot($this->bot);
    }
}
