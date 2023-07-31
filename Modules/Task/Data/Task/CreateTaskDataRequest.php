<?php

declare(strict_types=1);

namespace Modules\Task\Data\Task;

use App\Data\BaseData;
use Modules\Services\Enums\Service\ServiceProviderEnum;
use Modules\Task\Contracts\Data\Task\CreateTaskDataRequestContract;

final class CreateTaskDataRequest extends BaseData implements CreateTaskDataRequestContract
{
    public function __construct(
        public readonly ServiceProviderEnum $provider,
        public readonly int $action,
    ) {
    }
}
