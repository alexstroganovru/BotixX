<?php

declare(strict_types=1);

namespace Modules\Task\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Task\Entities\Task;
use Modules\Task\Entities\TaskStatus;
use Modules\Task\Enums\Task\TaskStatusEnum;

/**
 * @method static byStatus(TaskStatusEnum $status)
 * @method static new()
 * @method static queue()
 * @method static processing()
 * @method static success()
 * @method static warning()
 * @method static failed()
 * @method static stopped()
 * @method static closed()
 */
trait Statuses
{
    public function initializeStatuses(): void
    {
        $this->fillable[] = 'status';
        $this->casts['status'] = TaskStatusEnum::class;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(TaskStatus::class, 'task_id')->latest();
    }

    public function scopeNew(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TaskStatusEnum::NEW);
    }

    public function scopeQueue(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TaskStatusEnum::QUEUE);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TaskStatusEnum::PROCESSING);
    }

    public function scopeSuccess(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TaskStatusEnum::SUCCESS);
    }

    public function scopeWarning(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TaskStatusEnum::WARNING);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TaskStatusEnum::FAILED);
    }

    public function scopeStopped(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TaskStatusEnum::STOPPED);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: TaskStatusEnum::CLOSED);
    }

    protected static function bootStatuses(): void
    {
        static::saved(static function (Task $task): void {
            $task->isDirty('status') &&
            $task->statusList()->create(['status' => $task->status]);
        });
    }

    private function scopeByStatus(Builder $query, TaskStatusEnum $status): Builder
    {
        return $query->where('status', $status);
    }
}
