<?php

declare(strict_types=1);

namespace Modules\User\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\User\Entities\User\User;
use Modules\User\Entities\User\UserStatus;
use Modules\User\Enums\User\UserStatusEnum;

/**
 * @method static byStatus(UserStatusEnum $status)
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
        $this->casts['status'] = UserStatusEnum::class;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(UserStatus::class, 'owner_id')->latest();
    }

    public function scopeNew(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::NEW);
    }

    public function scopeQueue(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::QUEUE);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::PROCESSING);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::ACTIVE);
    }

    public function scopePaused(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::PAUSED);
    }

    public function scopeStopped(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::STOPPED);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::FAILED);
    }

    public function scopeBlocked(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::BLOCKED);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: UserStatusEnum::CLOSED);
    }

    protected static function bootStatuses(): void
    {
        static::saved(static function (User $user): void {
            $user->isDirty('status') &&
            $user->statusList()->create(['status' => $user->status]);
        });
    }

    private function scopeByStatus(Builder $query, UserStatusEnum $status): Builder
    {
        return $query->where('status', $status);
    }
}
