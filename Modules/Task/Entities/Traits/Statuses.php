<?php

declare(strict_types=1);

namespace Modules\Task\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Task\Entities\TaskStatus;
use Modules\Task\Enums\TaskStatusEnum;

/**
 * @method static new()
 * @method static queue()
 * @method static started()
 * @method static paused()
 * @method static failed()
 * @method static warning()
 * @method static success()
 * @method static cancel()
 */
trait Statuses
{
    public function initializeStatuses(): void
    {
        $this->fillable[] = 'status';
        $this->casts['status'] = TaskStatusEnum::class;
    }

    public function statuses(): HasMany
    {
        return $this->hasMany(TaskStatus::class)->latest();
    }

    public function scopeNew(Builder $query): Builder
    {
        return $this->taskByStatus($query, status: TaskStatusEnum::NEW);
    }

    public function scopeQueue(Builder $query): Builder
    {
        return $this->taskByStatus($query, status: TaskStatusEnum::QUEUE);
    }

    public function scopeStarted(Builder $query): Builder
    {
        return $this->taskByStatus($query, status: TaskStatusEnum::STARTED);
    }

    public function scopePaused(Builder $query): Builder
    {
        return $this->taskByStatus($query, status: TaskStatusEnum::PAUSED);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $this->taskByStatus($query, status: TaskStatusEnum::FAILED);
    }

    public function scopeWarning(Builder $query): Builder
    {
        return $this->taskByStatus($query, status: TaskStatusEnum::WARNING);
    }

    public function scopeSuccess(Builder $query): Builder
    {
        return $this->taskByStatus($query, status: TaskStatusEnum::SUCCESS);
    }

    public function scopeCancel(Builder $query): Builder
    {
        return $this->taskByStatus($query, status: TaskStatusEnum::CANCEL);
    }

    private function taskByStatus(Builder $query, TaskStatusEnum $status): Builder
    {
        return $query->where('status', $status);
    }
}
