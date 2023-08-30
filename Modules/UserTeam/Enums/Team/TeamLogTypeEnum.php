<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums\Team;

use InvalidArgumentException;

enum TeamLogTypeEnum: int
{
    case DEFAULT = 0;
    case CREATE = 1;
    case CHANGE_STATUS = 2;
    case INIT = 3;
    case INIT_BY_TELEGRAM = 4;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'create' => self::CREATE,
            'change_status' => self::CHANGE_STATUS,
            'init' => self::INIT,
            'init_telegram','init_by_telegram' => self::INIT_BY_TELEGRAM,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::CREATE => 'create',
            self::CHANGE_STATUS => 'change_status',
            self::INIT => 'init',
            self::INIT_BY_TELEGRAM => 'init_telegram',
            default => throw new InvalidArgumentException(),
        };
    }
}
