<?php

declare(strict_types=1);

namespace Modules\Bot\Enums\Message;

enum AlertTypeEnum: int
{
    case INFO = 0;
    case SUCCESS = 1;
    case CRITICAL = 2;
    case ERROR = 3;
    case WARNING = 4;
    case DEBUG = 5;
}
