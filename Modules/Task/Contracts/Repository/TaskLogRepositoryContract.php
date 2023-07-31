<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Repository;

use Modules\Task\Contracts\Data\Task\AddTaskLogRequestContract;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskLog;

interface TaskLogRepositoryContract
{
    public function add(Task $task, array|AddTaskLogRequestContract $request): ?TaskLog;
}
