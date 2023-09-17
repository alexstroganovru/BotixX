<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Data\Job\Bot\Dialoging;

interface DialogingRequestContract
{
    public function toArray(): array;
}
