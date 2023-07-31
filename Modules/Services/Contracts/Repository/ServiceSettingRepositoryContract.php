<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Repository;

use Modules\Services\Contracts\Data\Service\CreateServiceSettingRequestContract;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceSetting;

interface ServiceSettingRepositoryContract
{
    public function create(Service $service, array|CreateServiceSettingRequestContract $request): ServiceSetting;
}
