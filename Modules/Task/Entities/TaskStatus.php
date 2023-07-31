<?php

declare(strict_types=1);

namespace Modules\Task\Entities;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use Modules\Task\Enums\Task\TaskStatusEnum;

class TaskStatus extends BaseModel
{
    use CreatedAt;
    use HasUser;

    protected $fillable = ['status'];

    protected $casts = ['status' => TaskStatusEnum::class];
}
