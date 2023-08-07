<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Repository;

use Modules\Services\Contracts\Data\Service\AddServiceLogRequestContract;
use Modules\Services\Contracts\Data\Service\CreateServiceRequestContract;
use Modules\Services\Contracts\Data\Service\CreateServiceWithSettingRequestContract;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceLog;

interface ServiceRepositoryContract
{
    public function setting(): ServiceSettingRepositoryContract;

    public function log(): ServiceLogRepositoryContract;

    // ---

    public function existsBy(int|string|Service $service): bool;

    public function existsById(string $serviceId): bool;

    public function existsByToken(int|string $token): bool;

    public function existsByEntity(Service $service): bool;

    public function findBy(string|Service $service): Service;

    public function findById(string $serviceId): Service;

    public function findByToken(int|string $token): Service;

    public function findByEntity(Service $service): Service;

    public function create(array|CreateServiceRequestContract $request): Service;

    public function createWithSetting(array|CreateServiceWithSettingRequestContract $request): Service;

    public function addLog(Service $service, array|AddServiceLogRequestContract $request): ?ServiceLog;
}
