<?php

declare(strict_types=1);

namespace Modules\Services\Services\Service;

use Modules\Services\Contracts\Service\ServiceServiceContract;
use Modules\Services\Entities\Service;
use Modules\Services\Repositories\ServiceRepository;

final class ServiceFactory
{
    private Service $service;

    public function withModel(Service $service): self
    {
        $this->service = $service;

        return $this;
    }

    public function make(): ServiceServiceContract
    {
        $repository = ServiceRepository::default();

        return new ServiceService($this->service, $repository);
    }
}
