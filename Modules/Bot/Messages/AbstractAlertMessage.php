<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use Modules\Bot\Contracts\Message\AlertMessageContract;

abstract class AbstractAlertMessage extends AbstractTextMessage implements AlertMessageContract
{
}
