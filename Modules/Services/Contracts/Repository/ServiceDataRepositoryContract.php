<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Repository;

use Modules\Services\Contracts\Data\CreateServiceDataRequestContract;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceData;

interface ServiceDataRepositoryContract
{
    public function create(Service $service, array|CreateServiceDataRequestContract $data): ServiceData;
}
