<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Command;

interface CommandForPrivate
{
    public function runToPrivate(): void;
}
