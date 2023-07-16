<?php

declare(strict_types=1);

namespace Modules\Task\Services\Task;

use Modules\Task\Contracts\Service\TaskHubContract;
use Modules\Task\Contracts\Service\TaskServiceContract;
use Modules\Task\Entities\Task;

final class TaskHub implements TaskHubContract
{
    public static function task(Task $task): TaskServiceContract
    {
        return self::factory()
            ->withModel($task)
            ->make();
    }

    public static function factory(): TaskFactory
    {
        return new TaskFactory();
    }
}
