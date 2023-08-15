<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Message;

interface MessageContract
{
    public function toArray(): array;
}
