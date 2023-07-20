<?php

declare(strict_types=1);

namespace Modules\Services\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Services\Contracts\Data\CreateServiceLongRequestContract;
use Modules\Services\Contracts\Data\CreateServiceRequestContract;
use Modules\Services\Contracts\Repository\ServiceDataRepositoryContract;
use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Data\Service\CreateServiceDataRequest;
use Modules\Services\Data\Service\CreateServiceLongRequest;
use Modules\Services\Data\Service\CreateServiceRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Exceptions\ServiceNotFound;

readonly class ServiceRepository extends BaseRepository implements ServiceRepositoryContract
{
    public function __construct(
        public ServiceDataRepositoryContract $data,
    ) {
    }

    public function findBy(string|Service $service): Service
    {
        if ($service instanceof Service) {
            return $this->findByEntity($service);
        }

        if (isUuid($service)) {
            return $this->findById($service);
        }

        throw new ServiceNotFound();
    }

    public function findById(string $serviceId): Service
    {
        return Service::query()->findOr($serviceId, static fn () => throw new ServiceNotFound());
    }

    public function findByEntity(Service $service): Service
    {
        return $service;
    }

    public function create(array|CreateServiceRequest|CreateServiceRequestContract $data): Service
    {
        is_array($data) && $data = CreateServiceRequest::from($data);

        return Service::query()->create($data->toArray());
    }

    public function createLong(array|CreateServiceLongRequestContract $data): Service
    {
        is_array($data) && $data = CreateServiceLongRequest::from($data);

        return DB::transaction(function () use ($data): Service {
            $service = $this->create(CreateServiceRequest::from($data));

            $serviceData = CreateServiceDataRequest::from(['data' => $data->data]);

            $this->data->create($service, $serviceData);

            return $service;
        });
    }
}
