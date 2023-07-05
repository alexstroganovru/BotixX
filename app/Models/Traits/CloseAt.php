<?php

namespace App\Models\Traits;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait CloseAt
{
    public function initializeCloseAt(): void
    {
        // $this->fillable[] = 'close_at';
        $this->casts['close_at'] = 'datetime:d.m.Y H:i';
        $this->hidden[] = 'close_at';
    }

    public function opened(): bool
    {
        return $this->forceFill(['close_at' => null])->save();
    }

    public function closed(): bool
    {
        return $this->forceFill(['close_at' =>  Carbon::now()])->save();
    }

    public function scopeNotClose(Builder $query): Builder
    {
        return $query->whereNull('close_at');
    }

    protected function isClose(): Attribute
    {
        return Attribute::make(get: fn () => $this->close_at !== null);
    }
}
