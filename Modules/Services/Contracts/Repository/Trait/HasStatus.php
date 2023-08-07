<?php

declare(strict_types=1);

namespace Modules\Services\Contracts\Repository\Trait;

use Modules\Services\Entities\Service;
use Modules\Services\Enums\Service\ServiceStatusEnum;

interface HasStatus
{
    public function changeStatus(Service $service, ServiceStatusEnum $status = ServiceStatusEnum::NEW): void;

    public function changeStatusToNew(Service $service): void;

    public function changeStatusToQueue(Service $service): void;

    public function changeStatusToProcessing(Service $service): void;

    public function changeStatusToActive(Service $service): void;

    public function changeStatusToPaused(Service $service): void;

    public function changeStatusToStopped(Service $service): void;

    public function changeStatusToFailed(Service $service): void;

    public function changeStatusToBlocked(Service $service): void;

    public function changeStatusToClosed(Service $service): void;
}
