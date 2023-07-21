<?php

declare(strict_types=1);

namespace Modules\Bot\Enums\Commands;

use InvalidArgumentException;

enum HelpCommandEnum: int
{
    case INVITING = 0;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'invite', 'inviting' => self::INVITING,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::INVITING => 'inviting',
            default => throw new InvalidArgumentException(),
        };
    }
}
