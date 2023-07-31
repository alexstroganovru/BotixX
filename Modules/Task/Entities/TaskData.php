<?php

declare(strict_types=1);

namespace Modules\Task\Entities;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Services\Enums\Service\ServiceProviderEnum;
use Modules\Task\Database\factories\TaskDataFactory;
use Modules\Task\Entities\Traits\Accesses;
use Modules\Task\Enums\Task\TaskAccessEnum;

class TaskData extends BaseModel
{
    use Accesses;
    use CreatedAt;
    use HasFactory;

    protected $fillable = ['access', 'provider', 'action'];

    protected $guarded = ['uuid', 'provider', 'action'];

    protected $casts = [
        'access' => TaskAccessEnum::class,
        'provider' => ServiceProviderEnum::class,
    ];

    protected static function newFactory(): TaskDataFactory
    {
        return TaskDataFactory::new();
    }
}
