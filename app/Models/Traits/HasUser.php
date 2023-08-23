<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\User\Entities\User\User;

trait HasUser
{
    protected bool $canMassChangeUserId = false;

    protected string $userIdFieldName = 'user_id';

    public function canMassChangeUserId(): bool
    {
        return $this->canMassChangeUserId;
    }

    public function getUserIdFieldName(): string
    {
        return $this->userIdFieldName;
    }

    public function initializeHasUser(): void
    {
        $this->canMassChangeUserId() &&
        $this->fillable[] = $this->getUserIdFieldName();

        $this->hidden[] = $this->getUserIdFieldName();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, $this->getUserIdFieldName());
    }

    protected static function bootHasUser(): void
    {
        static::saving(static function (self $model): void {
            $fieldName = $model->getUserIdFieldName();

            empty($model->{$fieldName}) && $model->{$fieldName} = auth()->id();
        });
    }
}
