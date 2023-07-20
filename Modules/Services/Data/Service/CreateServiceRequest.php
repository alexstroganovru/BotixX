<?php

declare(strict_types=1);

namespace Modules\Services\Data\Service;

use Modules\Services\Contracts\Data\CreateServiceRequestContract;
use Modules\Services\Enums\ServiceProviderEnum;
use Spatie\LaravelData\Data;

final class CreateServiceRequest extends Data implements CreateServiceRequestContract
{
    public function __construct(
        public readonly ServiceProviderEnum $provider,
        public readonly ?string $token = null,
    ) {
    }
}
