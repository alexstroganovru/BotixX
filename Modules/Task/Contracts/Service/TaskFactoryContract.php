<?php

declare(strict_types=1);

namespace Modules\Task\Contracts\Service;

use Modules\Task\Entities\Task;

interface TaskFactoryContract
{
    public function withModel(Task $task): self;

    public function make(): TaskServiceContract;
}
