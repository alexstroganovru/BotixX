<?php

declare(strict_types=1);

namespace Modules\Services\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceStatus;
use Modules\Services\Enums\Service\ServiceStatusEnum;

/**
 * @method static byStatus(ServiceStatusEnum $status)
 * @method static new()
 * @method static queue()
 * @method static processing()
 * @method static active()
 * @method static paused()
 * @method static stopped()
 * @method static failed()
 * @method static blocked()
 * @method static closed()
 */
trait Statuses
{
    public function initializeStatuses(): void
    {
        $this->fillable[] = 'status';
        $this->casts['status'] = ServiceStatusEnum::class;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(ServiceStatus::class, 'service_id')->latest();
    }

    public function scopeNew(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::NEW);
    }

    public function scopeQueue(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::QUEUE);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::PROCESSING);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::ACTIVE);
    }

    public function scopePaused(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::PAUSED);
    }

    public function scopeStopped(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::STOPPED);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::FAILED);
    }

    public function scopeBlocked(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::BLOCKED);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceStatusEnum::CLOSED);
    }

    protected static function bootStatuses(): void
    {
        static::saved(static function (Service $service): void {
            $service->isDirty('status') &&
            $service->statusList()->create(['status' => $service->status]);
        });
    }

    private function scopeByStatus(Builder $query, ServiceStatusEnum $status): Builder
    {
        return $query->where('status', $status);
    }
}
