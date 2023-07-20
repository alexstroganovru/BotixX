<?php

declare(strict_types=1);

namespace Modules\Services\Services\Service;

use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Contracts\Service\ServiceServiceContract;
use Modules\Services\Entities\Service;

final class ServiceService implements ServiceServiceContract
{
    public function __construct(
        private Service $service,
        private readonly ServiceRepositoryContract $repository,
    ) {
    }

    public function get(): Service
    {
        return $this->service;
    }

    public function set(Service $service): self
    {
        $this->service = $service;

        return $this;
    }
}
