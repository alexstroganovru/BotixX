<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use Modules\Bot\Contracts\Message\AlertMessageContract;
use Modules\Bot\Enums\Message\AlertTypeEnum;

abstract class AbstractAlertMessage extends AbstractTextMessage implements AlertMessageContract
{
    public AlertTypeEnum $alertType = AlertTypeEnum::INFO;

    public function getAlertType(): AlertTypeEnum
    {
        return $this->alertType;
    }

    public function setAlertType(AlertTypeEnum $alertType): self
    {
        $this->alertType = $alertType;

        return $this;
    }
}
