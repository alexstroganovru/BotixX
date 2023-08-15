<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Exception;

use Modules\Bot\Contracts\Message\MessageContract;

interface ToTelegramException
{
    public function getMessageToTelegram(): MessageContract;
}
