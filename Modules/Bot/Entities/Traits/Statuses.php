<?php

declare(strict_types=1);

namespace Modules\Bot\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Bot\Entities\Bot\BotStatus;
use Modules\Bot\Enums\Bot\BotStatusEnum;

/**
 * @method static byStatus(BotStatus $status)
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
        $this->casts['status'] = BotStatusEnum::class;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(BotStatus::class, 'bot_id')->latest();
    }

    public function scopeNew(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::NEW);
    }

    public function scopeQueue(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::QUEUE);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::PROCESSING);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::ACTIVE);
    }

    public function scopePaused(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::PAUSED);
    }

    public function scopeStopped(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::STOPPED);
    }

    public function scopeFailed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::FAILED);
    }

    public function scopeBlocked(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::BLOCKED);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $this->scopeByStatus($query, status: BotStatusEnum::CLOSED);
    }

    protected static function bootStatuses(): void
    {
        static::saved(static function (Bot $bot): void {
            $bot->isDirty('status') &&
            $bot->statusList()->create(['status' => $bot->status]);
        });
    }

    private function scopeByStatus(Builder $query, BotStatusEnum $status): Builder
    {
        return $query->where('status', $status);
    }
}
