<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Repository;

use Modules\Services\Contracts\Data\Service\AddServiceLogRequestContract;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceLog;

interface ServiceLogRepositoryContract
{
    public function add(Service $service, array|AddServiceLogRequestContract $request): ?ServiceLog;
}
