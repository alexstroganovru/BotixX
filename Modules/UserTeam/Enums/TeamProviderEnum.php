<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums;

enum TeamProviderEnum: int
{
    case BOT = 0;

    case WEB = 1;

    case APP = 2;
}
