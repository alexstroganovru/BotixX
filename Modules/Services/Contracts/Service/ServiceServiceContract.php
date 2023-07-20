<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Service;

use Modules\Services\Entities\Service;

interface ServiceServiceContract
{
    public function get(): Service;

    public function set(Service $service): self;
}
