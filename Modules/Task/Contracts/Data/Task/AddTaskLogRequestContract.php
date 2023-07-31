<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Data\Task;

interface AddTaskLogRequestContract
{
    public function toArray(): array;
}
