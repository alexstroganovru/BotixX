<?php

declare(strict_types=1);

namespace Modules\Services\Enums\Service;

use InvalidArgumentException;

enum ServiceLogTypeEnum: int
{
    case DEFAULT = 0;
    case CREATE = 1;
    case CHANGE_STATUS = 2;
    case CREATE_SETTING = 3;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'create' => self::CREATE,
            'change_status' => self::CHANGE_STATUS,
            'create_setting' => self::CREATE_SETTING,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::CREATE => 'create',
            self::CHANGE_STATUS => 'change_status',
            self::CREATE_SETTING => 'create_setting',
            default => throw new InvalidArgumentException(),
        };
    }
}
