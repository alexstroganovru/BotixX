<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\MidJourney\Repositories;

use Modules\Services\Contracts\Data\CreateServiceLongRequestContract;
use Modules\Services\Entities\Service;
use Modules\Services\ExtServices\AI\MidJourney\Data\CreateMidJourneyLongRequest;
use Modules\Services\Repositories\ServiceRepository;

final readonly class MidJourneyRepository extends ServiceRepository
{
    public function createLong(array|CreateMidJourneyLongRequest|CreateServiceLongRequestContract $data): Service
    {
        is_array($data) && $data = CreateMidJourneyLongRequest::from($data);

        return parent::createLong($data);
    }
}
