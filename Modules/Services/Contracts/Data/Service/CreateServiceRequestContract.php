<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Data\Service;

interface CreateServiceRequestContract
{
    public function toArray(): array;
}
