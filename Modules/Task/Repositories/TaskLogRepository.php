<?php

declare(strict_types=1);

namespace Modules\Task\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Task\Contracts\Data\Task\AddTaskLogRequestContract;
use Modules\Task\Contracts\Repository\TaskLogRepositoryContract;
use Modules\Task\Data\Task\AddTaskLogRequest;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskLog;
use Throwable;

final readonly class TaskLogRepository extends BaseRepository implements TaskLogRepositoryContract
{
    public function add(Task $task, array|AddTaskLogRequestContract $request): ?TaskLog
    {
        is_array($request) && $request = AddTaskLogRequest::from($request);

        try {
            return DB::transaction(static fn (): TaskLog => $task->log()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            return null;
        }
    }
}
