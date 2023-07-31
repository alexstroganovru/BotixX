<?php

declare(strict_types=1);

namespace Modules\Task\Entities\Traits;

use Illuminate\Database\Eloquent\Builder;
use Modules\Task\Enums\Task\TaskAccessEnum;

/**
 * @method static byAccess(TaskAccessEnum $access)
 * @method static public ()
 * @method static private ()
 * @method static protected ()
 */
trait Accesses
{
    public function initializeAccesses(): void
    {
        $this->fillable[] = 'access';
        $this->casts['access'] = TaskAccessEnum::class;
    }

    public function scopePublic(Builder $query): Builder
    {
        return $this->scopeByAccess($query, access: TaskAccessEnum::PUBLIC);
    }

    public function scopePrivate(Builder $query): Builder
    {
        return $this->scopeByAccess($query, access: TaskAccessEnum::PRIVATE);
    }

    public function scopeProtected(Builder $query): Builder
    {
        return $this->scopeByAccess($query, access: TaskAccessEnum::PROTECTED);
    }

    private function scopeByAccess(Builder $query, TaskAccessEnum $access): Builder
    {
        return $query->where('access', $access);
    }
}
