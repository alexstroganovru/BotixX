<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\User\Entities\User;

trait UserId
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function initializeUserId(): void
    {
        $this->hidden[] = 'user_id';
    }

    protected static function bootUserId(): void
    {
        static::saving(static function ($model): void {
            $model->user_id = auth()->id();
        });
    }
}
