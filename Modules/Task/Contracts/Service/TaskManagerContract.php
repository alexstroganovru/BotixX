<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Service;

use Modules\Task\Entities\Task;

interface TaskManagerContract
{
    public static function task(Task $task): TaskServiceContract;

    public static function factory(): TaskFactoryContract;
}
