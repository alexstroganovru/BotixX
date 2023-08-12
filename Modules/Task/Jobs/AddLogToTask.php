<?php

namespace Modules\Task\Jobs;

use App\Jobs\AbstractJob;
use Modules\Task\Contracts\Repository\TaskRepositoryContract;
use Modules\Task\Data\Task\AddTaskLogRequest;
use Modules\Task\Entities\Task;
use Modules\Task\Enums\Task\TaskLogTypeEnum;

final class AddLogToTask extends AbstractJob
{
    public function __construct(
        public readonly Task $task,
        public readonly array $data,
        public readonly ?TaskLogTypeEnum $type = TaskLogTypeEnum::DEFAULT,
    ) {
    }

    public function handle(TaskRepositoryContract $repository): void
    {
        $repository->addLog(
            $this->task,
            AddTaskLogRequest::from([
                'type' => $this->type,
                'data' => $this->data,
            ])
        );
    }
}
