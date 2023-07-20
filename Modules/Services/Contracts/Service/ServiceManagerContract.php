<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Service;

use Modules\Services\Entities\Service;

interface ServiceManagerContract
{
    public static function service(Service $service): ServiceServiceContract;

    public static function factory(): ServiceFactoryContract;
}
