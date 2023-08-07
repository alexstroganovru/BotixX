<?php

declare(strict_types=1);

namespace Modules\User\Enums\User;

use InvalidArgumentException;

enum UserProviderEnum: int
{
    case DEFAULT = 0;
    case PHONE = 1;
    case EMAIL = 2;
    case TELEGRAM = 3;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'phone' => self::PHONE,
            'email' => self::EMAIL,
            'telegram' => self::TELEGRAM,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::PHONE => 'phone',
            self::EMAIL => 'email',
            self::TELEGRAM => 'telegram',
            default => throw new InvalidArgumentException(),
        };
    }
}
