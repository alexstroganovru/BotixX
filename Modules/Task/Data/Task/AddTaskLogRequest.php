<?php

declare(strict_types=1);

namespace Modules\Task\Data\Task;

use App\Data\BaseData;
use Modules\Task\Contracts\Data\Task\AddTaskLogRequestContract;
use Modules\Task\Enums\Task\TaskLogTypeEnum;

final class AddTaskLogRequest extends BaseData implements AddTaskLogRequestContract
{
    public function __construct(
        public readonly ?TaskLogTypeEnum $type = TaskLogTypeEnum::DEFAULT,
        public readonly array $data = [],
    ) {
    }
}
