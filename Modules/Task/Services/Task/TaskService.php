<?php

declare(strict_types=1);

namespace Modules\Task\Services\Task;

use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Contracts\Service\TaskServiceContract;
use Modules\Task\Entities\Task;

final class TaskService implements TaskServiceContract
{
    public function __construct(
        private Task $task,
        private readonly TaskRepositoryContract $repository,
    ) {
    }

    public function get(): Task
    {
        return $this->task;
    }

    public function set(Task $task): self
    {
        $this->task = $task;

        return $this;
    }
}
