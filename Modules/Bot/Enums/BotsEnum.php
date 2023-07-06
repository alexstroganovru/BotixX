<?php

declare(strict_types=1);

namespace Modules\Bot\Enums;

use InvalidArgumentException;

enum BotsEnum: int
{
    case ART_BOT = 0;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'art_bot' => self::ART_BOT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::ART_BOT => 'art_bot',
            default => throw new InvalidArgumentException(),
        };
    }
}
