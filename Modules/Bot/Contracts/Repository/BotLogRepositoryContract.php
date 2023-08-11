<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\Bot\Contracts\Data\Entity\Bot\AddBotLogRequestContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotLog;

interface BotLogRepositoryContract
{
    public function add(Bot $bot, array|AddBotLogRequestContract $request): ?BotLog;
}
