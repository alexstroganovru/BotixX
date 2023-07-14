<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums;

enum TeamTypeEnum: int
{
    case P2P = 0;

    case GROUP = 1;

    case ADMIN = 99;
}
