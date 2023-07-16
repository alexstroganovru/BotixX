<?php

declare(strict_types=1);

namespace Modules\Task\Data\Task;

use Modules\Services\Enums\ServiceProviderEnum;
use Modules\Task\Contracts\Data\CreateTaskDataRequestContract;
use Spatie\LaravelData\Data;

final class CreateTaskDataRequest extends Data implements CreateTaskDataRequestContract
{
    public function __construct(
        public readonly ServiceProviderEnum $provider,
        public readonly int $action,
    ) {
    }
}
