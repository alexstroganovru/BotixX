<?php

declare(strict_types=1);

namespace Modules\Task\Repositories\Traits;

use DB;
use Modules\Task\Entities\Task;
use Modules\Task\Enums\Task\TaskStatusEnum;
use Modules\Task\Exceptions\Model\Task\TaskNotChangeStatus;
use Throwable;

trait HasStatus
{
    public function changeStatus(Task $task, TaskStatusEnum $status = TaskStatusEnum::NEW): void
    {
        try {
            DB::transaction(static fn () => $task->update(['status' => $status]));
        } catch (Throwable $e) {
            report($e);
            throw new TaskNotChangeStatus();
        }
    }

    public function changeStatusToNew(Task $task): void
    {
        $this->changeStatus($task);
    }

    public function changeStatusToQueue(Task $task): void
    {
        $this->changeStatus($task, status: TaskStatusEnum::QUEUE);
    }

    public function changeStatusToProcessing(Task $task): void
    {
        $this->changeStatus($task, status: TaskStatusEnum::PROCESSING);
    }

    public function changeStatusToSuccess(Task $task): void
    {
        $this->changeStatus($task, status: TaskStatusEnum::SUCCESS);
    }

    public function changeStatusToWarning(Task $task): void
    {
        $this->changeStatus($task, status: TaskStatusEnum::WARNING);
    }

    public function changeStatusToFailed(Task $task): void
    {
        $this->changeStatus($task, status: TaskStatusEnum::FAILED);
    }

    public function changeStatusToStopped(Task $task): void
    {
        $this->changeStatus($task, status: TaskStatusEnum::STOPPED);
    }

    public function changeStatusToBlocked(Task $task): void
    {
        $this->changeStatus($task, status: TaskStatusEnum::BLOCKED);
    }

    public function changeStatusToClosed(Task $task): void
    {
        $this->changeStatus($task, status: TaskStatusEnum::CLOSED);
    }
}
