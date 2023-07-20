<?php

declare(strict_types=1);

namespace Modules\Services\Services\Service;

use Modules\Services\Contracts\Service\ServiceFactoryContract;
use Modules\Services\Contracts\Service\ServiceManagerContract;
use Modules\Services\Contracts\Service\ServiceServiceContract;
use Modules\Services\Entities\Service;

final class ServiceManager implements ServiceManagerContract
{
    public static function service(Service $service): ServiceServiceContract
    {
        return self::factory()
            ->withModel($service)
            ->make();
    }

    public static function factory(): ServiceFactoryContract
    {
        return new ServiceFactory();
    }
}
