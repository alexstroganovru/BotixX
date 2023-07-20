<?php

declare(strict_types=1);

namespace Modules\Services\Services\Service;

use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Contracts\Service\ServiceFactoryContract;
use Modules\Services\Contracts\Service\ServiceServiceContract;
use Modules\Services\Entities\Service;

final class ServiceFactory implements ServiceFactoryContract
{
    private Service $service;

    public function withModel(Service $service): self
    {
        $this->service = $service;

        return $this;
    }

    public function make(): ServiceServiceContract
    {
        return app()->make(ServiceServiceContract::class, [
            'service' => $this->service,
            'repository' => $this->createRepository(),
        ]);
    }

    private function createRepository(): ServiceRepositoryContract
    {
        return app()->make(ServiceRepositoryContract::class);
    }
}
