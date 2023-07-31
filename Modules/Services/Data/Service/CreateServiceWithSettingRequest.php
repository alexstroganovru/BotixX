<?php

declare(strict_types=1);

namespace Modules\Services\Data\Service;

use App\Data\BaseData;
use Modules\Services\Contracts\Data\Service\CreateServiceWithSettingRequestContract;
use Modules\Services\Contracts\Data\Service\ServiceConfigDataContract;
use Modules\Services\Enums\Service\ServiceProviderEnum;

final class CreateServiceWithSettingRequest extends BaseData implements CreateServiceWithSettingRequestContract
{
    public function __construct(
        public readonly ServiceProviderEnum $provider,
        public readonly ?string $token = null,
        public readonly ?ServiceConfigDataContract $config = null,
    ) {
    }
}
