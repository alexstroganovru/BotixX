<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Repository\Trait;

use Modules\Task\Entities\Task;
use Modules\Task\Enums\Task\TaskStatusEnum;

interface HasStatus
{
    public function changeStatus(Task $task, TaskStatusEnum $status = TaskStatusEnum::NEW): void;

    public function changeStatusToNew(Task $task): void;

    public function changeStatusToQueue(Task $task): void;

    public function changeStatusToProcessing(Task $task): void;

    public function changeStatusToSuccess(Task $task): void;

    public function changeStatusToWarning(Task $task): void;

    public function changeStatusToFailed(Task $task): void;

    public function changeStatusToStopped(Task $task): void;

    public function changeStatusToBlocked(Task $task): void;

    public function changeStatusToClosed(Task $task): void;
}
