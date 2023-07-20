<?php

declare(strict_types=1);

namespace Modules\Services\Data\Service;

use Modules\Services\Contracts\Data\CreateServiceDataRequestContract;
use Modules\Services\Contracts\Data\CreateServiceLongRequestContract;
use Modules\Services\Enums\ServiceProviderEnum;
use Spatie\LaravelData\Data;

final class CreateServiceLongRequest extends Data implements CreateServiceLongRequestContract
{
    public function __construct(
        public readonly ServiceProviderEnum $provider,
        public readonly ?string $token = null,
        public readonly ?CreateServiceDataRequestContract $data = null,
    ) {
    }
}
