<?php

declare(strict_types=1);

namespace Modules\Services\Repositories\Traits;

use DB;
use Modules\Services\Entities\Service;
use Modules\Services\Enums\Service\ServiceStatusEnum;
use Modules\Services\Exceptions\Model\ServiceNotChangeStatus;
use Throwable;

trait HasStatus
{
    public function changeStatus(Service $service, ServiceStatusEnum $status = ServiceStatusEnum::NEW): void
    {
        try {
            DB::transaction(static fn () => $service->update(['status' => $status]));
        } catch (Throwable $e) {
            report($e);
            throw new ServiceNotChangeStatus();
        }
    }

    public function changeStatusToNew(Service $service): void
    {
        $this->changeStatus($service);
    }

    public function changeStatusToQueue(Service $service): void
    {
        $this->changeStatus($service, status: ServiceStatusEnum::QUEUE);
    }

    public function changeStatusToProcessing(Service $service): void
    {
        $this->changeStatus($service, status: ServiceStatusEnum::PROCESSING);
    }

    public function changeStatusToActive(Service $service): void
    {
        $this->changeStatus($service, status: ServiceStatusEnum::ACTIVE);
    }

    public function changeStatusToPaused(Service $service): void
    {
        $this->changeStatus($service, status: ServiceStatusEnum::PAUSED);
    }

    public function changeStatusToStopped(Service $service): void
    {
        $this->changeStatus($service, status: ServiceStatusEnum::STOPPED);
    }

    public function changeStatusToFailed(Service $service): void
    {
        $this->changeStatus($service, status: ServiceStatusEnum::FAILED);
    }

    public function changeStatusToBlocked(Service $service): void
    {
        $this->changeStatus($service, status: ServiceStatusEnum::BLOCKED);
    }

    public function changeStatusToClosed(Service $service): void
    {
        $this->changeStatus($service, status: ServiceStatusEnum::CLOSED);
    }
}
