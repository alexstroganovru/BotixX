<?php

namespace App\Models\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait BlockedAt
{
    public function initializeBlockedAt(): void
    {
        // $this->fillable[] = 'blocked_at';
        $this->casts['blocked_at'] = 'datetime:d.m.Y H:i';
        $this->hidden[] = 'blocked_at';

        $this->appends[] = 'is_blocked';
    }

    public function unblocked(): bool
    {
        return $this->forceFill(['blocked_at' => null])->save();
    }

    public function blocked(): bool
    {
        return $this->forceFill(['blocked_at' => Carbon::now()])->save();
    }

    public function scopeNotBlocked(Builder $query): Builder
    {
        return $query->whereNull('blocked_at');
    }

    protected static function bootBlockedAt(): void
    {
        static::saving(static function (self $model): void {
            // TODO: An incomprehensible error when appends adds fields to the query when adding
            unset($model->is_blocked);
        });
    }

    protected function isBlocked(): Attribute
    {
        return Attribute::make(get: fn () => $this->blocked_at !== null);
    }
}
