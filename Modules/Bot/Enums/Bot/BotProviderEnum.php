<?php

declare(strict_types=1);

namespace Modules\Bot\Enums\Bot;

use InvalidArgumentException;

enum BotProviderEnum: int
{
    case DEFAULT = 0;
    case TELEGRAM = 1;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'telegram' => self::TELEGRAM,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::TELEGRAM => 'telegram',
            default => throw new InvalidArgumentException(),
        };
    }
}
