<?php

declare(strict_types=1);

namespace Modules\Task\Entities;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Services\Enums\ServiceProviderEnum;
use Modules\Task\Database\factories\TaskDataFactory;

class TaskData extends BaseModel
{
    use CreatedAt;
    use HasFactory;

    protected $fillable = ['provider', 'action', 'request', 'raw', 'pure'];

    protected $guarded = ['uuid', 'provider', 'action', 'request', 'raw', 'pure'];

    protected $casts = ['provider' => ServiceProviderEnum::class];

    protected static function newFactory(): TaskDataFactory
    {
        return TaskDataFactory::new();
    }
}
