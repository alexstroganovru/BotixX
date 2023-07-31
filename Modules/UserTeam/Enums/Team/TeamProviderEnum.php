<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums\Team;

use InvalidArgumentException;

enum TeamProviderEnum: int
{
    case WEB = 0;
    case APP = 1;
    case TELEGRAM_BOT = 2;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'web', 'site', 'website' => self::WEB,
            'app', 'ios', 'android' => self::APP,
            'telegram', 'tg', 'telegrambot', 'telegramBot', 'telegram_bot', 'telegram-bot' => self::TELEGRAM_BOT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::WEB => 'web',
            self::APP => 'app',
            self::TELEGRAM_BOT => 'telegram',
            default => throw new InvalidArgumentException(),
        };
    }
}
