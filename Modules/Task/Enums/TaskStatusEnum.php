<?php

declare(strict_types=1);

namespace Modules\Task\Enums;

use InvalidArgumentException;

enum TaskStatusEnum: int
{
    case NEW = 0;
    case QUEUE = 1;
    case STARTED = 2;
    case PAUSED = 3;
    case FAILED = 4;
    case WARNING = 5;
    case SUCCESS = 6;
    case CANCEL = 7;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,
            'queue' => self::QUEUE,
            'started' => self::STARTED,
            'paused' => self::PAUSED,
            'failed' => self::FAILED,
            'warning' => self::WARNING,
            'success' => self::SUCCESS,
            'cancel' => self::CANCEL,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::QUEUE => 'queue',
            self::STARTED => 'started',
            self::PAUSED => 'paused',
            self::FAILED => 'failed',
            self::WARNING => 'warning',
            self::SUCCESS => 'success',
            self::CANCEL => 'cancel',
            default => throw new InvalidArgumentException(),
        };
    }
}
