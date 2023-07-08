<?php

declare(strict_types=1);

namespace Modules\Bot\Enums;

use InvalidArgumentException;

enum BotProviderEnum: int
{
    case TELEGRAM = 0;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'telegram' => self::TELEGRAM,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::TELEGRAM => 'telegram',
            default => throw new InvalidArgumentException(),
        };
    }
}
