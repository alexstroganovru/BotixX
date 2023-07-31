<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service;

interface BotCommandHandlerContract
{
    public function init(): void;
}
