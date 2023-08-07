<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Repository;

use Modules\Task\Contracts\Data\Task\AddTaskLogRequestContract;
use Modules\Task\Contracts\Data\Task\CreateTaskRequestContract;
use Modules\Task\Contracts\Data\Task\CreateTaskWithDataRequestContract;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskLog;

interface TaskRepositoryContract
{
    public function data(): TaskDataRepositoryContract;

    public function log(): TaskLogRepositoryContract;

    // ---

    public function existsBy(string|Task $task): bool;

    public function existsById(string $taskId): bool;

    public function existsByEntity(Task $task): bool;

    public function findBy(string|Task $task): Task;

    public function findById(string $taskId): Task;

    public function findByEntity(Task $task): Task;

    public function create(array|CreateTaskRequestContract $request): Task;

    public function createWithData(array|CreateTaskWithDataRequestContract $request): Task;

    public function addLog(Task $task, array|AddTaskLogRequestContract $request): ?TaskLog;
}
