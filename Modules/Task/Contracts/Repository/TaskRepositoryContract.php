<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Repository;

use Modules\Task\Contracts\Data\CreateTaskLongRequestContract;
use Modules\Task\Contracts\Data\CreateTaskRequestContract;
use Modules\Task\Entities\Task;

interface TaskRepositoryContract
{
    public function findBy(string|Task $task): Task;

    public function findById(string $taskId): Task;

    public function findByEntity(Task $task): Task;

    public function create(array|CreateTaskRequestContract $data): Task;

    public function createLong(array|CreateTaskLongRequestContract $data): Task;
}
