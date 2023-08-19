<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Command;

interface CommandForChannel
{
    public function runToChannel(): void;
}
