<?php

declare(strict_types=1);

namespace Modules\Services\Repositories;

use App\Repositories\BaseRepository;
use DB;
use Modules\Services\Contracts\Data\Service\AddServiceLogRequestContract;
use Modules\Services\Contracts\Data\Service\CreateServiceRequestContract;
use Modules\Services\Contracts\Data\Service\CreateServiceWithSettingRequestContract;
use Modules\Services\Contracts\Repository\ServiceLogRepositoryContract;
use Modules\Services\Contracts\Repository\ServiceRepositoryContract;
use Modules\Services\Contracts\Repository\ServiceSettingRepositoryContract;
use Modules\Services\Contracts\Repository\Trait\HasStatus;
use Modules\Services\Data\Service\CreateServiceRequest;
use Modules\Services\Data\Service\CreateServiceSettingRequest;
use Modules\Services\Data\Service\CreateServiceWithSettingRequest;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceLog;
use Modules\Services\Exceptions\Model\ServiceNotCreated;
use Modules\Services\Exceptions\Model\ServiceNotFound;
use Modules\Services\Repositories\Traits\HasStatus as HasStatusTrait;
use Throwable;

readonly class ServiceRepository extends BaseRepository implements HasStatus, ServiceRepositoryContract
{
    use HasStatusTrait;

    public function __construct(
        public ServiceSettingRepositoryContract $setting,
        public ServiceLogRepositoryContract $log,
    ) {
    }

    public function setting(): ServiceSettingRepositoryContract
    {
        return $this->setting;
    }

    public function log(): ServiceLogRepositoryContract
    {
        return $this->log;
    }

    // ---

    public function existsBy(int|string|Service $service): bool
    {
        if ($service instanceof Service) {
            return $this->existsByEntity($service);
        }

        if (isUuid($service)) {
            return $this->existsById($service);
        }

        return $this->existsByToken($service);
    }

    public function existsById(string $serviceId): bool
    {
        return Service::query()->whereKey($serviceId)->exists();
    }

    public function existsByToken(int|string $token): bool
    {
        return Service::query()->where('token', $token)->exists();
    }

    public function existsByEntity(Service $service): bool
    {
        return $this->existsById($service->getKey());
    }

    public function findBy(int|string|Service $service): Service
    {
        if ($service instanceof Service) {
            return $this->findByEntity($service);
        }

        if (isUuid($service)) {
            return $this->findById($service);
        }

        return $this->findByToken($service);
    }

    public function findById(string $serviceId): Service
    {
        return Service::query()->findOr($serviceId, static fn () => throw new ServiceNotFound());
    }

    public function findByToken(int|string $token): Service
    {
        return Service::query()->where('token', $token)->firstOr(static fn () => throw new ServiceNotFound());
    }

    public function findByEntity(Service $service): Service
    {
        return $this->findById($service->getKey());
    }

    public function create(array|CreateServiceRequestContract $request): Service
    {
        is_array($request) && $request = CreateServiceRequest::from($request);

        try {
            return DB::transaction(static fn (): Service => Service::query()->create($request->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new ServiceNotCreated();
        }
    }

    public function createWithSetting(array|CreateServiceWithSettingRequestContract $request): Service
    {
        is_array($request) && $request = CreateServiceWithSettingRequest::from($request);

        try {
            return DB::transaction(function () use ($request): Service {
                $service = $this->create(CreateServiceRequest::from($request));

                $this->setting()->create($service, CreateServiceSettingRequest::from($request));

                return $service;
            });
        } catch (Throwable) {
            throw new ServiceNotCreated();
        }
    }

    public function addLog(Service $service, array|AddServiceLogRequestContract $request): ?ServiceLog
    {
        return $this->log()->add($service, $request);
    }
}
