<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use Modules\Bot\Contracts\Message\MessageContract;

abstract class AbstractMessage implements MessageContract
{
    abstract public function toArray(): array;
}
