<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums\Team\Participant;

use InvalidArgumentException;

enum TeamParticipantRoleEnum: int
{
    case SUPER_ADMIN = 99;
    case OWNER = 5;
    case ADMIN = 4;
    case MODERATOR = 3;
    case PROMPT_ENGINEER = 2;
    case USER = 1;
    case GUEST = 0;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'super-admin' => self::SUPER_ADMIN,
            'owner' => self::OWNER,
            'admin', 'administrator' => self::ADMIN,
            'moder', 'moderator' => self::MODERATOR,
            'prompt', 'prompt-engineer' => self::PROMPT_ENGINEER,
            'user' => self::USER,
            'guest' => self::GUEST,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'super_admin',
            self::OWNER => 'owner',
            self::ADMIN => 'admin',
            self::MODERATOR => 'moderator',
            self::PROMPT_ENGINEER => 'prompt',
            self::USER => 'user',
            self::GUEST => 'guest',
            default => throw new InvalidArgumentException(),
        };
    }

    public static function fromTelegramStatus(string $status): self
    {
        return match ($status) {
            'creator' => self::OWNER,
            'administrator' => self::ADMIN,
            default => throw new InvalidArgumentException(),
        };
    }
}
