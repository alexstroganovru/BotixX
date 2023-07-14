<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums;

enum TeamRoleEnum: int
{
    case SUPER_ADMIN = 99;

    case OWNER = 5;

    case ADMIN = 4;

    case MODERATOR = 3;

    case PROMPT_ENGINEER = 2;

    case USER = 1;

    case GUEST = 0;
}
