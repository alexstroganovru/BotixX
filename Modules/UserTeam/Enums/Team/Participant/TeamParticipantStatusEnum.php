<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums\Team\Participant;

use InvalidArgumentException;

enum TeamParticipantStatusEnum: int
{
    case ACTIVE = 0;
    case MUTED = 1;
    case DEMOTED = 2;
    case BANNED = 3;
    case REMOVED = 4;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'active' => self::ACTIVE,
            'muted' => self::MUTED,
            'demoted' => self::DEMOTED,
            'banned' => self::BANNED,
            'removed' => self::REMOVED,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::ACTIVE => 'active',
            self::MUTED => 'muted',
            self::DEMOTED => 'demoted',
            self::BANNED => 'banned',
            self::REMOVED => 'removed',
            default => throw new InvalidArgumentException(),
        };
    }
}
