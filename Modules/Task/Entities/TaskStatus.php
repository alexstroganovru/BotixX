<?php

declare(strict_types=1);

namespace Modules\Task\Entities;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\UserId;
use Modules\Task\Enums\TaskStatusEnum;

class TaskStatus extends BaseModel
{
    use CreatedAt;
    use UserId;

    protected $fillable = ['status'];

    protected $casts = ['status' => TaskStatusEnum::class];
}
