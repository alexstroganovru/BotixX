<?php

declare(strict_types=1);

namespace Modules\Services\Enums\Actions\MidJourney;

enum MidJourneyActionsEnum: int
{
    case Imagine = 0;
    case Upscale = 1;
}
