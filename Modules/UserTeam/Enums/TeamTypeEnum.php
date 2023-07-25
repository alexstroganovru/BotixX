<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums;

use InvalidArgumentException;

enum TeamTypeEnum: int
{
    case P2P = 0;
    case GROUP = 1;
    case CHANNEL = 2;
    case ADMIN = 99;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'personal', 'p2p' => self::P2P,
            'chat', 'group' => self::GROUP,
            'channel' => self::CHANNEL,
            'admin' => self::ADMIN,
            default => throw new InvalidArgumentException(),
        };
    }

    public static function fromTelegramChatType(string $type): self
    {
        return match ($type) {
            'private' => self::P2P,
            'supergroup', 'group' => self::GROUP,
            'channel' => self::CHANNEL,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::P2P => 'p2p',
            self::GROUP => 'group',
            self::CHANNEL => 'channel',
            self::ADMIN => 'admin',
            default => throw new InvalidArgumentException(),
        };
    }
}
