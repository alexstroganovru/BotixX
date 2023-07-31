<?php

declare(strict_types=1);

namespace Modules\Task\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Task\Contracts\Data\Task\AddTaskLogRequestContract;
use Modules\Task\Contracts\Data\Task\CreateTaskRequestContract;
use Modules\Task\Contracts\Data\Task\CreateTaskWithDataRequestContract;
use Modules\Task\Contracts\Repository\TaskDataRepositoryContract;
use Modules\Task\Contracts\Repository\TaskLogRepositoryContract;
use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Data\Task\CreateTaskDataRequest;
use Modules\Task\Data\Task\CreateTaskRequest;
use Modules\Task\Data\Task\CreateTaskWithDataRequest;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskLog;
use Modules\Task\Exceptions\Model\Task\TaskNotCreated;
use Modules\Task\Exceptions\Model\Task\TaskNotFound;
use Throwable;

final readonly class TaskRepository extends BaseRepository implements TaskRepositoryContract
{
    public function __construct(
        public TaskDataRepositoryContract $data,
        public TaskLogRepositoryContract $log,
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

    public function create(array|CreateTaskRequestContract $request): Task
    {
        is_array($request) && $request = CreateTaskRequest::from($request);

        try {
            return DB::transaction(static fn () => Task::query()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new TaskNotCreated();
        }
    }

    public function createWithData(array|CreateTaskWithDataRequestContract $request): Task
    {
        is_array($request) && $request = CreateTaskWithDataRequest::from($request);

        try {
            return DB::transaction(function () use ($request): Task {
                $task = $this->create(CreateTaskRequest::from($request));

                $taskRequest = CreateTaskDataRequest::from(
                    array_merge([
                        'provider' => $task->service->provider,
                    ], $request->toArray()),
                );

                $this->data->create($task, $taskRequest);

                return $task;
            });
        } catch (Throwable) {
            throw new TaskNotCreated();
        }
    }

    public function addLog(Task $task, array|AddTaskLogRequestContract $request): ?TaskLog
    {
        return $this->log->add($task, $request);
    }
}
