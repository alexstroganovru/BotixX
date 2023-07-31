<?php

declare(strict_types=1);

namespace Modules\Services\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceSettingStatus;
use Modules\Services\Enums\Service\ServiceSettingStatusEnum;

/**
 * @method static byStatus(ServiceSettingStatusEnum $status)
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
trait StatusesSetting
{
    public function initializeStatusesData(): void
    {
        $this->fillable[] = 'status';
        $this->casts['status'] = ServiceSettingStatusEnum::class;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(ServiceSettingStatus::class, 'data_id')->latest();
    }

    public function scopeNew(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::NEW);
    }

    public function scopeQueue(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::QUEUE);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::PROCESSING);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::ACTIVE);
    }

    public function scopePaused(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::PAUSED);
    }

    public function scopeStopped(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::STOPPED);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::FAILED);
    }

    public function scopeBlocked(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::BLOCKED);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: ServiceSettingStatusEnum::CLOSED);
    }

    protected static function bootStatusesData(): void
    {
        static::saved(static function (Service $service): void {
            $service->isDirty('status') &&
            $service->statusList()->create(['status' => $service->status]);
        });
    }

    private function scopeByStatus(Builder $query, ServiceSettingStatusEnum $status): Builder
    {
        return $query->where('status', $status);
    }
}
