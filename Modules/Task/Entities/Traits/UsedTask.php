<?php

declare(strict_types=1);

namespace Modules\Task\Entities\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Task\Entities\Task;

trait UsedTask
{
    public function taskList(): BelongsToMany
    {
        return $this->belongsToMany(
            Task::class,
            'task_bindings',
            'ownerable_id',
            'task_id',
        );
    }
}
