<?php

namespace App\Models\Traits;

trait CreatedAt
{
    public function initializeCreatedAt(): void
    {
        $this->timestamps = false;

        $this->casts['fillable'] = 'created_at';
        $this->casts['created_at'] = 'datetime:d.m.Y H:i';
    }

    protected static function bootCreatedAt(): void
    {
        static::creating(static function ($model): void {
            ! $model->created_at && $model->created_at = $model->freshTimestamp();
        });
    }
}
