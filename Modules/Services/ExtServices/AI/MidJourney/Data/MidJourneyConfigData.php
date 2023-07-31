<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\MidJourney\Data;

use App\Data\BaseData;
use Modules\Services\Contracts\Data\Service\ServiceConfigDataContract;

final class MidJourneyConfigData extends BaseData implements ServiceConfigDataContract
{
    public function __construct(
        public readonly string $channel_id,
        public readonly ?string $user_id = null,
        public readonly ?string $guild_id = null,
    ) {
    }
}
