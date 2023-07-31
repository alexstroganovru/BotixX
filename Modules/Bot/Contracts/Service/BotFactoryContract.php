<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Entities\Bot\Bot;

interface BotFactoryContract
{
    public function withModel(Bot $bot): self;

    public function make(): BotContract;
}
