<?php

declare(strict_types=1);

namespace Modules\Task\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Task\Contracts\Data\CreateTaskLongRequestContract;
use Modules\Task\Contracts\Data\CreateTaskRequestContract;
use Modules\Task\Contracts\Repository\TaskDataRepositoryContract;
use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Data\Task\CreateTaskDataRequest;
use Modules\Task\Data\Task\CreateTaskLongRequest;
use Modules\Task\Data\Task\CreateTaskRequest;
use Modules\Task\Entities\Task;
use Modules\Task\Exceptions\TaskNotFound;

final readonly class TaskRepository extends BaseRepository implements TaskRepositoryContract
{
    public function __construct(
        public TaskDataRepositoryContract $data,
    ) {
    }

    public function findBy(string|Task $task): Task
    {
        if ($task instanceof Task) {
            return $this->findByEntity($task);
        }

        if (isUuid($task)) {
            return $this->findById($task);
        }

        throw new TaskNotFound();
    }

    public function findById(string $taskId): Task
    {
        return Task::query()->findOr($taskId, static fn () => throw new TaskNotFound());
    }

    public function findByEntity(Task $task): Task
    {
        return $task;
    }

    public function create(array|CreateTaskRequest|CreateTaskRequestContract $data): Task
    {
        is_array($data) && $data = CreateTaskRequest::from($data);

        return DB::transaction(static fn (): Task => Task::query()->create($data->toArray()));
    }

    public function createLong(array|CreateTaskLongRequestContract $data): Task
    {
        is_array($data) && $data = CreateTaskLongRequest::from($data);

        return DB::transaction(function () use ($data): Task {
            $task = $this->create(CreateTaskRequest::from($data));

            $taskData = CreateTaskDataRequest::from(array_merge($data->toArray(), [
                'provider' => $task->service->provider,
            ]));

            $this->data->create($task, $taskData);

            return $task;
        });
    }
}
