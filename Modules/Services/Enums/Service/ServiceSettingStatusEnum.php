<?php

declare(strict_types=1);

namespace Modules\Services\Enums\Service;

use InvalidArgumentException;

enum ServiceSettingStatusEnum: int
{
    case NEW = 0;
    case QUEUE = 1;
    case PROCESSING = 2;
    case ACTIVE = 3;
    case PAUSED = 4;
    case STOPPED = 5;
    case FAILED = 6;
    case BLOCKED = 7;
    case CLOSED = 8;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,
            'queue' => self::QUEUE,
            'processing' => self::PROCESSING,
            'active' => self::ACTIVE,
            'paused' => self::PAUSED,
            'stopped' => self::STOPPED,
            'failed' => self::FAILED,
            'blocked' => self::BLOCKED,
            'closed' => self::CLOSED,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::QUEUE => 'queue',
            self::PROCESSING => 'processing',
            self::ACTIVE => 'active',
            self::PAUSED => 'paused',
            self::STOPPED => 'stopped',
            self::FAILED => 'failed',
            self::BLOCKED => 'blocked',
            self::CLOSED => 'closed',
            default => throw new InvalidArgumentException(),
        };
    }
}
