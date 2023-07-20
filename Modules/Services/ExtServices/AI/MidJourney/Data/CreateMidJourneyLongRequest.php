<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\MidJourney\Data;

use Modules\Services\Contracts\Data\CreateServiceLongRequestContract;
use Modules\Services\Enums\ServiceProviderEnum;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\Size;
use Spatie\LaravelData\Data;

final class CreateMidJourneyLongRequest extends Data implements CreateServiceLongRequestContract
{
    public readonly ServiceProviderEnum $provider;

    public function __construct(
        #[Size(46)]
        public readonly string $token,
        #[DataCollectionOf(CreateMidJourneyDataRequest::class)]
        public readonly CreateMidJourneyDataRequest $data,
    ) {
        $this->provider = ServiceProviderEnum::MID_JOURNEY;
    }
}
