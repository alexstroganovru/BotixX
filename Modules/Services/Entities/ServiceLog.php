<?php

declare(strict_types=1);

namespace Modules\Services\Entities;

use App\Models\BaseModelLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Services\Database\factories\ServiceLogFactory;
use Modules\Services\Enums\Service\ServiceLogTypeEnum;

class ServiceLog extends BaseModelLog
{
    protected $casts = ['type' => ServiceLogTypeEnum::class, 'data' => 'array'];

    public function model(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    protected static function newFactory(): ServiceLogFactory
    {
        return ServiceLogFactory::new();
    }
}
