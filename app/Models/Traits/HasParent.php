<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasParent
{
    public function getKeyParentId(): string
    {
        return 'parent_id';
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, $this->getKeyParentId(), 'uuid');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, $this->getKeyParentId(), 'uuid');
    }

    protected function hasChildren(): Attribute
    {
        return Attribute::make(get: fn (): bool => $this->children->isNotEmpty());
    }
}
