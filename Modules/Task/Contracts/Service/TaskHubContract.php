<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Service;

use Modules\Task\Entities\Task;
use Modules\Task\Services\Task\TaskFactory;

interface TaskHubContract
{
    public static function task(Task $task): TaskServiceContract;

    public static function factory(): TaskFactory;
}
