<?php

declare(strict_types=1);

namespace Modules\Bot\Jobs;

use App\Jobs\AbstractJob;
use Modules\Bot\Contracts\Service\BotContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Services\BotManager;

abstract class AbstractBotJob extends AbstractJob
{
    public readonly Bot $bot;

    protected function getBotService(): BotContract
    {
        return BotManager::bot($this->bot);
    }
}
