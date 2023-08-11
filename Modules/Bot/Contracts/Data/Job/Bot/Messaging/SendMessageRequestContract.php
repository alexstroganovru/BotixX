<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Data\Job\Bot\Messaging;

interface SendMessageRequestContract
{
    public function toArray(): array;
}
