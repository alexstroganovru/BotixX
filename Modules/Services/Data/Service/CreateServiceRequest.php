<?php

declare(strict_types=1);

namespace Modules\Services\Data\Service;

use App\Data\BaseData;
use Modules\Services\Contracts\Data\Service\CreateServiceRequestContract;
use Modules\Services\Enums\Service\ServiceProviderEnum;

final class CreateServiceRequest extends BaseData implements CreateServiceRequestContract
{
    public function __construct(
        public readonly ServiceProviderEnum $provider,
        public readonly ?string $token = null,
    ) {
    }
}
