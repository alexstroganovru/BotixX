<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Data;

interface CreateTaskRequestContract
{
    public function toArray(): array;
}
