<?php

declare(strict_types=1);

namespace App\Enums;

enum LanguageEnum: int
{
    case EN = 0;

    case RU = 1;

    public static function fromSlug(string $slug = null): self
    {
        return match ($slug) {
            'ru' => self::RU,
            default => self::EN,
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::RU => 'ru',
            default => 'en',
        };
    }
}
