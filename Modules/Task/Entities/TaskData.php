<?php

declare(strict_types=1);

namespace Modules\Task\Entities;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use Modules\Services\Enums\ServiceProviderEnum;

class TaskData extends BaseModel
{
    use CreatedAt;

    protected $fillable = ['provider', 'action', 'request', 'raw', 'pure'];

    protected $guarded = ['uuid', 'provider', 'action', 'request', 'raw', 'pure'];

    protected $casts = ['provider' => ServiceProviderEnum::class];
}
