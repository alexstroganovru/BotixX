<?php

declare(strict_types=1);

namespace Modules\Task\Entities\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Modules\Task\Entities\Task;

trait UsedTask
{
    public function tasks(): MorphMany
    {
        return $this->morphMany(Task::class, 'ownerable')->latest();
    }

    public function task(): MorphOne
    {
        return $this->tasks()->one();
    }
}
