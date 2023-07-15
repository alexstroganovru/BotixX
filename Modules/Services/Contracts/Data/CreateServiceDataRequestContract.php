<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Data;

interface CreateServiceDataRequestContract
{
    public function toArray(): array;
}
