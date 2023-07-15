<?php

declare(strict_types=1);

namespace Modules\UserTeam\Enums;

enum TeamProviderEnum: int
{
    case WEB = 0;

    case APP = 1;
    case TELEGRAM_BOT = 2;
}
