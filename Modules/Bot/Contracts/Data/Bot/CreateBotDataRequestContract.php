<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Data\Bot;

interface CreateBotDataRequestContract
{
    public function toArray(): array;
}
