<?php

declare(strict_types=1);

namespace Modules\Task\Services\Task;

use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Contracts\Service\TaskServiceContract;
use Modules\Task\Entities\Task;

final readonly class TaskService implements TaskServiceContract
{
    public function __construct(
        private Task $task,
        private TaskRepositoryContract $repository,
    ) {
    }
}
