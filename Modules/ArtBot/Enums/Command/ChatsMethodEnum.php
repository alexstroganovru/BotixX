<?php

declare(strict_types=1);

namespace Modules\ArtBot\Enums\Command;

enum ChatsMethodEnum: string
{
    case ADD_SERVICE = 'add';
    case ALL_SERVICES = 'services';
    case STATISTIC = 'stat';
    case SETTING = 'setting';
}
