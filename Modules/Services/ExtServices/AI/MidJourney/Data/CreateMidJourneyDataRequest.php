<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\MidJourney\Data;

use Modules\Services\Contracts\Data\CreateServiceDataRequestContract;
use Spatie\LaravelData\Data;

final class CreateMidJourneyDataRequest extends Data implements CreateServiceDataRequestContract
{
    public function __construct(
        public readonly string $channel_id,
        public readonly ?string $user_id = null,
        public readonly ?string $guild_id = null,
    ) {
    }
}
