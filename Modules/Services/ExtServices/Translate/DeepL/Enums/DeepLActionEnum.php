<?php

declare(strict_types=1);

namespace Modules\Services\ExtServices\Translate\DeepL\Enums;

use InvalidArgumentException;

enum DeepLActionEnum: int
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
