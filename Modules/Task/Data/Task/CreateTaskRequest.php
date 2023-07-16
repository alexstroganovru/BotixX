<?php

declare(strict_types=1);

namespace Modules\Task\Data\Task;

use Modules\Task\Contracts\Data\CreateTaskRequestContract;
use Modules\Task\Enums\TaskStatusEnum;
use Spatie\LaravelData\Data;

final class CreateTaskRequest extends Data implements CreateTaskRequestContract
{
    public function __construct(
        public readonly int $action,
        public readonly string $service_id,
        public readonly ?string $setting_id = null,
        public readonly TaskStatusEnum $status = TaskStatusEnum::NEW,
    ) {
    }
}
