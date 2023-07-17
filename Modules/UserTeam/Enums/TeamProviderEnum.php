<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums;

use InvalidArgumentException;

enum TeamProviderEnum: int
{
    case WEB = 0;
    case APP = 1;
    case BOT = 2;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'web' => self::WEB,
            'app' => self::APP,
            'telegram', 'telegram-bot', 'bot' => self::BOT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::WEB => 'web',
            self::APP => 'app',
            self::BOT => 'bot',
            default => throw new InvalidArgumentException(),
        };
    }
}
