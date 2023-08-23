<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Message;

use Modules\Bot\Enums\Message\AlertTypeEnum;

interface AlertMessageContract extends MessageContract
{
    public function getAlertType(): AlertTypeEnum;

    public function setAlertType(AlertTypeEnum $alertType): self;
}
