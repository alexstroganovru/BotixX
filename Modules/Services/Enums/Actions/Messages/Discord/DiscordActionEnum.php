<?php

declare(strict_types=1);

namespace Modules\Services\Enums\Actions\Messages\Discord;

use InvalidArgumentException;

enum DiscordActionEnum: int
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
