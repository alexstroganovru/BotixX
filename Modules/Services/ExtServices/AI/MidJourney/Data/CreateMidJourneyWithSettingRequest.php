<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\MidJourney\Data;

use App\Data\BaseData;
use Modules\Services\Contracts\Data\Service\CreateServiceWithSettingRequestContract;
use Modules\Services\Enums\Service\ServiceProviderEnum;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\Size;

final class CreateMidJourneyWithSettingRequest extends BaseData implements CreateServiceWithSettingRequestContract
{
    public readonly ServiceProviderEnum $provider;

    public function __construct(
        #[Size(46)]
        public readonly string $token,
        #[DataCollectionOf(MidJourneyConfigData::class)]
        public readonly MidJourneyConfigData $config,
    ) {
        $this->provider = ServiceProviderEnum::MID_JOURNEY;
    }
}
