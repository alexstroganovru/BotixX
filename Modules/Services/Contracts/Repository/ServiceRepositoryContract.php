<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Repository;

use Modules\Services\Contracts\Data\CreateServiceRequestContract;
use Modules\Services\Entities\Service;
use Modules\Services\ExtServices\AI\MidJourney\Data\CreateMidJourneyRequest;

interface ServiceRepositoryContract
{
    public function findBy(string|Service $service): Service;

    public function findById(string $serviceId): Service;

    public function findByEntity(Service $service): Service;

    public function createByDefault(array|CreateServiceRequestContract $data): Service;

    public function createByMidJourney(array|CreateMidJourneyRequest $data): Service;
}
