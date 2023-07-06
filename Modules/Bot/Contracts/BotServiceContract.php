<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts;

use Modules\Bot\Enums\BotsEnum;

interface BotServiceContract
{
    public function setBot(BotsEnum $bot): self;

    public function factory(): BotFactoryContract;
}
