<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Team\TeamStatus;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;

/**
 * @method static byStatus(TeamStatusEnum $status)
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
        $this->casts['status'] = TeamStatusEnum::class;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(TeamStatus::class, 'team_id')->latest();
    }

    public function scopeNew(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::NEW);
    }

    public function scopeQueue(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::QUEUE);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::PROCESSING);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::ACTIVE);
    }

    public function scopePaused(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::PAUSED);
    }

    public function scopeStopped(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::STOPPED);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::FAILED);
    }

    public function scopeBlocked(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::BLOCKED);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TeamStatusEnum::CLOSED);
    }

    protected static function bootStatuses(): void
    {
        static::saved(static function (Team $team): void {
            $team->isDirty('status') &&
            $team->statusList()->create(['status' => $team->status]);
        });
    }

    private function scopeByStatus(Builder $query, TeamStatusEnum $status): Builder
    {
        return $query->where('status', $status);
    }
}
