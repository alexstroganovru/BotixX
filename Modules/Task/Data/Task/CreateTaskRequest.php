<?php

declare(strict_types=1);

namespace Modules\Task\Data\Task;

use App\Data\BaseData;
use Modules\Task\Contracts\Data\Task\CreateTaskRequestContract;
use Modules\Task\Enums\Task\TaskStatusEnum;

final class CreateTaskRequest extends BaseData implements CreateTaskRequestContract
{
    public function __construct(
        public readonly string $service_id,
        public readonly ?string $setting_id = null,
        public readonly TaskStatusEnum $status = TaskStatusEnum::NEW,
    ) {
    }
}
