<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Data\Entity\Bot;

interface CreateBotDataRequestContract
{
    public function toArray(): array;
}
