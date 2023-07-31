<?php

declare(strict_types=1);

namespace Modules\Task\Data\Task;

use App\Data\BaseData;
use Modules\Task\Contracts\Data\Task\CreateTaskWithDataRequestContract;
use Modules\Task\Enums\Task\TaskStatusEnum;

final class CreateTaskWithDataRequest extends BaseData implements CreateTaskWithDataRequestContract
{
    public function __construct(
        public readonly int $action,
        public readonly string $service_id,
        public readonly ?string $setting_id = null,
        public readonly TaskStatusEnum $status = TaskStatusEnum::NEW,
    ) {
    }
}
