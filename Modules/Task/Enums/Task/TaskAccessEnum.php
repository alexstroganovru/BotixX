<?php

declare(strict_types=1);

namespace Modules\Task\Enums\Task;

use InvalidArgumentException;

enum TaskAccessEnum: int
{
    case PUBLIC = 0;
    case PRIVATE = 1;
    case PROTECTED = 2;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'public' => self::PUBLIC,
            'private' => self::PRIVATE,
            'protected' => self::PROTECTED,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::PUBLIC => 'public',
            self::PRIVATE => 'private',
            self::PROTECTED => 'protected',
            default => throw new InvalidArgumentException(),
        };
    }
}
