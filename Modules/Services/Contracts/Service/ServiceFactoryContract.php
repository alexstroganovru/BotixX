<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Service;

use Modules\Services\Entities\Service;

interface ServiceFactoryContract
{
    public function withModel(Service $service): self;

    public function make(): ServiceServiceContract;
}
