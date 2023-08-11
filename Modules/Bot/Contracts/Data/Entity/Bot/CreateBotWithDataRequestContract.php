<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Data\Entity\Bot;

interface CreateBotWithDataRequestContract
{
    public function toArray(): array;
}
