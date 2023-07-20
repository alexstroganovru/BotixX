<?php

declare(strict_types=1);

namespace Modules\Task\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Task\Contracts\Data\CreateTaskDataRequestContract;
use Modules\Task\Contracts\Repository\TaskDataRepositoryContract;
use Modules\Task\Data\Task\CreateTaskDataRequest;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskData;

final readonly class TaskDataRepository extends BaseRepository implements TaskDataRepositoryContract
{
    public function create(Task $task, array|CreateTaskDataRequestContract $data): TaskData
    {
        is_array($data) && $data = CreateTaskDataRequest::from($data);

        return DB::transaction(static fn (): TaskData => $task->data()->create($data->toArray()));
    }
}
