<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Data\Entity\Bot;

interface CreateBotRequestContract
{
    public function toArray(): array;
}
