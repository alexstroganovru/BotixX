<?php

declare(strict_types=1);

namespace Modules\Task\Services\Task;

use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Contracts\Service\TaskFactoryContract;
use Modules\Task\Contracts\Service\TaskServiceContract;
use Modules\Task\Entities\Task;

final class TaskFactory implements TaskFactoryContract
{
    private Task $task;

    public function withModel(Task $task): self
    {
        $this->task = $task;

        return $this;
    }

    public function make(): TaskServiceContract
    {
        return app()->make(TaskServiceContract::class, [
            'task' => $this->task,
            'repository' => $this->createRepository(),
        ]);
    }

    private function createRepository(): TaskRepositoryContract
    {
        return app()->make(TaskRepositoryContract::class);
    }
}
