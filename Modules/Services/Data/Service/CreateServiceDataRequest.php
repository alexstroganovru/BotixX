<?php

declare(strict_types=1);

namespace Modules\Services\Data\Service;

use Modules\Services\Contracts\Data\CreateServiceDataRequestContract;
use Spatie\LaravelData\Data;

final class CreateServiceDataRequest extends Data implements CreateServiceDataRequestContract
{
    public function __construct(
        public readonly ?CreateServiceDataRequestContract $data = null,
    ) {
    }
}
