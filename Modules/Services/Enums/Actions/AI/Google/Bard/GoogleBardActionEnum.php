<?php

declare(strict_types=1);

namespace Modules\Services\Enums\Actions\AI\Google\Bard;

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
