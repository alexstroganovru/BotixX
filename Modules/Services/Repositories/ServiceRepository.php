<?php

declare(strict_types=1);

namespace Modules\Services\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Services\Contracts\Data\CreateServiceRequestContract;
use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Data\Service\CreateServiceRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Exceptions\ServiceNotFound;
use Modules\Services\ExtServices\AI\MidJourney\Data\CreateMidJourneyRequest;

final readonly class ServiceRepository extends BaseRepository implements ServiceRepositoryContract
{
    public function __construct(
    ) {
    }

    public static function default(): self
    {
        return new self();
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

    public function createByDefault(array|CreateServiceRequestContract $data): Service
    {
        is_array($data) && $data = CreateServiceRequest::from($data);

        return $this->_createBy($data);
    }

    public function createByMidJourney(array|CreateMidJourneyRequest $data): Service
    {
        is_array($data) && $data = CreateMidJourneyRequest::from($data);

        return $this->_createBy($data);
    }

    private function _createBy(CreateServiceRequestContract $data): Service
    {
        return DB::transaction(static function () use ($data) {
            $service = Service::query()->create($data->toArray());
            $service->data()->create($data->data);

            return $service;
        });
    }
}
