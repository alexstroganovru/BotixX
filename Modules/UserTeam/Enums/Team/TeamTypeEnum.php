<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums\Team;

use InvalidArgumentException;

enum TeamTypeEnum: int
{
    case P2P = 0;
    case GROUP = 1;
    case CHANNEL = 2;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'personal', 'private', 'p2p' => self::P2P,
            'chat', 'group' => self::GROUP,
            'channel' => self::CHANNEL,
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
            default => throw new InvalidArgumentException(),
        };
    }
}
