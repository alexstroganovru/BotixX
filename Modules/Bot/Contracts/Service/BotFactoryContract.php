<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

use Modules\Bot\Enums\BotEnum;

interface BotFactoryContract
{
    public function withEnum(BotEnum $bot): self;

    public function make(): BotContract;
}
