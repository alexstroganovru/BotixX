<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Repository;

use Modules\Services\Contracts\Data\CreateServiceLongRequestContract;
use Modules\Services\Contracts\Data\CreateServiceRequestContract;
use Modules\Services\Entities\Service;

interface ServiceRepositoryContract
{
    public function findBy(string|Service $service): Service;

    public function findById(string $serviceId): Service;

    public function findByEntity(Service $service): Service;

    public function create(array|CreateServiceRequestContract $data): Service;

    public function createLong(array|CreateServiceLongRequestContract $data): Service;
}
