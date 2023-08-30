<?php

declare(strict_types=1);

namespace Modules\Bot\Dialogs;

use KootLabs\TelegramBotDialogs\Dialog;
use Modules\Bot\Contracts\Dialog\DialogContract;

abstract class AbstractDialog extends Dialog implements DialogContract
{
}
