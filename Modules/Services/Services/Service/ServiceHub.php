<?php

declare(strict_types=1);

namespace Modules\Services\Services\Service;

use Modules\Services\Contracts\Service\ServiceHubContract;
use Modules\Services\Contracts\Service\ServiceServiceContract;
use Modules\Services\Entities\Service;

final class ServiceHub implements ServiceHubContract
{
    public static function service(Service $service): ServiceServiceContract
    {
        return self::factory()
            ->withModel($service)
            ->make();
    }

    public static function factory(): ServiceFactory
    {
        return new ServiceFactory();
    }
}
