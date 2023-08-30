<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Provider\Action;

interface BotCommandsActionContract
{
    public function getMenuCommands(): array;
}
