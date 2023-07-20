<?php

declare(strict_types=1);

namespace Modules\Task\Services\Task;

use Modules\Task\Contracts\Service\TaskFactoryContract;
use Modules\Task\Contracts\Service\TaskManagerContract;
use Modules\Task\Contracts\Service\TaskServiceContract;
use Modules\Task\Entities\Task;

final class TaskManager implements TaskManagerContract
{
    public static function task(Task $task): TaskServiceContract
    {
        return self::factory()
            ->withModel($task)
            ->make();
    }

    public static function factory(): TaskFactoryContract
    {
        return new TaskFactory();
    }
}
