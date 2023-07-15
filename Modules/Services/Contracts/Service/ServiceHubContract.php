<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Service;

use Modules\Services\Entities\Service;
use Modules\Services\Services\Service\ServiceFactory;

interface ServiceHubContract
{
    public static function service(Service $service): ServiceServiceContract;

    public static function factory(): ServiceFactory;
}
