<?php

declare(strict_types=1);

namespace Modules\User\Contracts\Data\User;

interface CreateUserWithDataRequestContract
{
    public function toArray(): array;
}
