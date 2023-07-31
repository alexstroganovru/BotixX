<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\MidJourney\Enums;

use InvalidArgumentException;

enum MidJourneyActionEnum: int
{
    case IMAGINE = 0;
    case UPSCALE = 1;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'imagine' => self::IMAGINE,
            'upscale' => self::UPSCALE,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::IMAGINE => 'imagine',
            self::UPSCALE => 'upscale',
            default => throw new InvalidArgumentException(),
        };
    }
}
