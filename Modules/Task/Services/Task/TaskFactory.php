<?php

declare(strict_types=1);

namespace Modules\Task\Services\Task;

use Modules\Task\Contracts\Service\TaskServiceContract;
use Modules\Task\Entities\Task;
use Modules\Task\Repositories\TaskRepository;

final class TaskFactory
{
    private Task $task;

    public function withModel(Task $task): self
    {
        $this->task = $task;

        return $this;
    }

    public function make(): TaskServiceContract
    {
        $repository = TaskRepository::default();

        return new TaskService($this->task, $repository);
    }
}
