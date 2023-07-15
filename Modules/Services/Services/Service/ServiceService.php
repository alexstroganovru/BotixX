<?php

declare(strict_types=1);

namespace Modules\Services\Services\Service;

use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Contracts\Service\ServiceServiceContract;
use Modules\Services\Entities\Service;

final readonly class ServiceService implements ServiceServiceContract
{
    public function __construct(
        private Service $service,
        private ServiceRepositoryContract $repository,
    ) {
    }
}
