<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\MidJourney\Data;

use Modules\Services\Contracts\Data\CreateServiceRequestContract;
use Modules\Services\Enums\ServiceProviderEnum;
use Spatie\LaravelData\Data;

final class CreateMidJourneyRequest extends Data implements CreateServiceRequestContract
{
    protected ServiceProviderEnum $provider = ServiceProviderEnum::MID_JOURNEY;

    public function __construct(
        public readonly string $token,
        public readonly CreateMidJourneyDataRequest $data,
    ) {
    }
}
