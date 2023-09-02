<?php

declare(strict_types=1);

namespace Modules\Services\Entities\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceSetting;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;

trait UsedService
{
    public function serviceList(): HasManyDeep
    {
        return $this->hasManyDeep(
            Service::class,
            ['service_bindings', ServiceSetting::class],
            [['ownerable_type', 'ownerable_id'], 'uuid', 'uuid'],
            [null, 'setting_id', 'service_id']
        );
    }

    public function serviceSettingList(): BelongsToMany
    {
        return $this->belongsToMany(
            ServiceSetting::class,
            'service_bindings',
            'ownerable_id',
            'setting_id',
        );
    }
}
