<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Command;

interface CommandForGroup
{
    public function runToGroup(): void;
}
