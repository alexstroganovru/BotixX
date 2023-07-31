<?php

declare(strict_types=1);

namespace Modules\Task\Enums\Task;

use InvalidArgumentException;

enum TaskStatusEnum: int
{
    case NEW = 0;
    case QUEUE = 1;
    case PROCESSING = 2;
    case SUCCESS = 3;
    case WARNING = 4;
    case FAILED = 5;
    case STOPPED = 6;
    case BLOCKED = 7;
    case CLOSED = 8;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,
            'queue' => self::QUEUE,
            'processing' => self::PROCESSING,
            'success' => self::SUCCESS,
            'warning' => self::WARNING,
            'failed' => self::FAILED,
            'stopped' => self::STOPPED,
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
            self::SUCCESS => 'success',
            self::WARNING => 'warning',
            self::FAILED => 'failed',
            self::STOPPED => 'stopped',
            self::BLOCKED => 'blocked',
            self::CLOSED => 'closed',
            default => throw new InvalidArgumentException(),
        };
    }
}
