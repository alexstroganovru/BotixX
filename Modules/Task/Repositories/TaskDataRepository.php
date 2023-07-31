<?php

declare(strict_types=1);

namespace Modules\Task\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Task\Contracts\Data\Task\CreateTaskDataRequestContract;
use Modules\Task\Contracts\Repository\TaskDataRepositoryContract;
use Modules\Task\Data\Task\CreateTaskDataRequest;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskData;
use Modules\Task\Exceptions\Model\Task\TaskDataNotCreated;
use Throwable;

final readonly class TaskDataRepository extends BaseRepository implements TaskDataRepositoryContract
{
    public function create(Task $task, array|CreateTaskDataRequestContract $request): TaskData
    {
        is_array($request) && $request = CreateTaskDataRequest::from($request);

        try {
            return DB::transaction(static fn (): TaskData => $task->data()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new TaskDataNotCreated();
        }
    }
}
