<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasParent
{
    protected string $parentIdFieldName = 'parent_id';

    public function getParentIdFieldName(): string
    {
        return $this->parentIdFieldName;
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, $this->getParentIdFieldName());
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, $this->getParentIdFieldName());
    }

    protected function hasChildren(): Attribute
    {
        return Attribute::make(get: fn (): bool => $this->children()->exists());
    }
}
