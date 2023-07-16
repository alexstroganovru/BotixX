<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Data;

interface CreateTaskDataRequestContract
{
    public function toArray(): array;
}
