<?php

declare(strict_types=1);

namespace Modules\Task\Enums;

enum TaskAccessEnum: int
{
    case PUBLIC = 0;
    case PRIVATE = 1;
    case PROTECTED = 2;
}
