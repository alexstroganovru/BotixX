<?php

declare(strict_types=1);

namespace Modules\Task\Enums;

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
}
