<?php

declare(strict_types=1);

namespace Modules\Services\Entities;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use Modules\Services\Enums\Service\ServiceStatusEnum;

class ServiceStatus extends BaseModel
{
    use CreatedAt;
    use HasUser;

    protected $fillable = ['status'];

    protected $casts = ['status' => ServiceStatusEnum::class];
}
