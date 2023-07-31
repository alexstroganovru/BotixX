<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Repository;

use Modules\Task\Contracts\Data\Task\CreateTaskDataRequestContract;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskData;

interface TaskDataRepositoryContract
{
    public function create(Task $task, array|CreateTaskDataRequestContract $request): TaskData;
}
