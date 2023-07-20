<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\User\Entities\User;

trait HasUser
{
    public function changeUserId(): bool
    {
        return false;
    }

    public function getUserIdFieldName(): string
    {
        return 'user_id';
    }

    public function initializeHasUser(): void
    {
        $this->changeUserId() &&
        $this->fillable[] = $this->getUserIdFieldName();

        $this->hidden[] = $this->getUserIdFieldName();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, $this->getUserIdFieldName());
    }

    protected static function bootHasUser(): void
    {
        static::saving(static function (Model $model): void {
            $fieldName = $model->getUserIdFieldName();

            empty($model->{$fieldName}) && $model->{$fieldName} = auth()->id();
        });
    }
}
