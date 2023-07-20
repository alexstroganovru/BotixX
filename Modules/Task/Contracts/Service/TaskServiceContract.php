<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Service;

use Modules\Task\Entities\Task;

interface TaskServiceContract
{
    public function get(): Task;

    public function set(Task $task): self;
}
