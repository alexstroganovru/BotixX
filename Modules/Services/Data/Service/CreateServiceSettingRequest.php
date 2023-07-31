<?php

declare(strict_types=1);

namespace Modules\Services\Data\Service;

use App\Data\BaseData;
use Modules\Services\Contracts\Data\Service\CreateServiceSettingRequestContract;

final class CreateServiceSettingRequest extends BaseData implements CreateServiceSettingRequestContract
{
    public function __construct(
        public readonly ?CreateServiceSettingRequestContract $config = null,
    ) {
    }
}
