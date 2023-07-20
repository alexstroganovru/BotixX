<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Data;

interface CreateTaskLongRequestContract
{
    public function toArray(): array;
}
