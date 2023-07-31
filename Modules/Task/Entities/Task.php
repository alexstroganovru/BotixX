<?php

declare(strict_types=1);

namespace Modules\Task\Entities;

use App\Contracts\Model\HasLog;
use App\Models\BaseModel;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceSetting;
use Modules\Task\Database\factories\TaskFactory;
use Modules\Task\Entities\Traits\Statuses;

class Task extends BaseModel implements HasLog
{
    use HasAlias;
    use HasFactory;
    use HasUser;
    use SoftDeletes;
    use Statuses;

    public const MORPH_ALIAS = 'task';

    protected $fillable = ['service_id', 'setting_id'];

    protected $hidden = ['uuid', 'ownerable_id', 'ownerable_type', 'service_id', 'setting_id', 'pivot'];

    public function dataList(): HasMany
    {
        return $this->hasMany(TaskData::class, 'task_id')->latest();
    }

    public function data(): HasOne
    {
        return $this->dataList()->one();
    }

    public function ownerable(): MorphTo
    {
        return $this->morphTo();
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function setting(): BelongsTo
    {
        return $this->belongsTo(ServiceSetting::class, 'setting_id');
    }

    public function logList(): HasMany
    {
        return $this->hasMany(TaskLog::class, 'task_id')->latest();
    }

    public function log(): HasOne
    {
        return $this->logList()->one();
    }

    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}
