<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Repository;

use Modules\Bot\Contracts\Data\Entity\Bot\CreateBotDataRequestContract;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotData;

interface BotDataRepositoryContract
{
    public function create(Bot $bot, array|CreateBotDataRequestContract $request): BotData;
}
