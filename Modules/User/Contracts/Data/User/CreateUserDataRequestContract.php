<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Data\User;

interface CreateUserDataRequestContract
{
    public function toArray(): array;
}
