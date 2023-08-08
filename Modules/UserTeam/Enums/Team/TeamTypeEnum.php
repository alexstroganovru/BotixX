<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums\Team;

use InvalidArgumentException;

enum TeamTypeEnum: int
{
    case PRIVATE = 0;
    case GROUP = 1;
    case CHANNEL = 2;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'private', 'personal', 'p2p' => self::PRIVATE,
            'group', 'chat' => self::GROUP,
            'channel' => self::CHANNEL,
            default => throw new InvalidArgumentException(),
        };
    }

    public static function fromTelegramChatType(string $type): self
    {
        return match ($type) {
            'private' => self::PRIVATE,
            'group', 'supergroup' => self::GROUP,
            'channel' => self::CHANNEL,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::PRIVATE => 'private',
            self::GROUP => 'group',
            self::CHANNEL => 'channel',
            default => throw new InvalidArgumentException(),
        };
    }
}
