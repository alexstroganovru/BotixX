<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Data;

interface CreateUserRequestContract
{
    public function toArray(): array;
}
