<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\AI\Google\Bard\Enums;

use InvalidArgumentException;

enum GoogleBardActionEnum: int
{
    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            default => throw new InvalidArgumentException(),
        };
    }
}
