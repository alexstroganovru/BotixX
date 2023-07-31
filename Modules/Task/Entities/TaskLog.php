<?php

declare(strict_types=1);

namespace Modules\Task\Entities;

use App\Models\BaseModelLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Task\Database\factories\TaskLogFactory;
use Modules\Task\Enums\Task\TaskLogTypeEnum;

class TaskLog extends BaseModelLog
{
    protected $casts = ['type' => TaskLogTypeEnum::class, 'data' => 'array'];

    public function model(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    protected static function newFactory(): TaskLogFactory
    {
        return TaskLogFactory::new();
    }
}
