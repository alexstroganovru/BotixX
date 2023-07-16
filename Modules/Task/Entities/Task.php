<?php

declare(strict_types=1);

namespace Modules\Task\Entities;

use App\Models\BaseModel;
use App\Models\Traits\BlockedAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\UserId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Services\Entities\Service;
use Modules\Services\Entities\ServiceData;
use Modules\Task\Database\factories\TaskFactory;
use Modules\Task\Entities\Traits\Accesses;
use Modules\Task\Entities\Traits\Statuses;

class Task extends BaseModel
{
    use Accesses;
    use BlockedAt;
    use HasAlias;
    use HasFactory;
    use SoftDeletes;
    use Statuses;
    use UserId;

    public const MORPH_ALIAS = 'task';

    protected $fillable = ['service_id', 'setting_id'];

    protected $hidden = ['uuid', 'ownerable_id', 'ownerable_type', 'service_id', 'setting_id', 'pivot'];

    protected $casts = [
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
        'start_at' => 'datetime:d.m.Y H:i',
        'finish_at' => 'datetime:d.m.Y H:i',
    ];

    public function data(): HasMany
    {
        return $this->hasMany(TaskData::class)->latest();
    }

    public function statuses(): HasMany
    {
        return $this->hasMany(TaskStatus::class)->latest();
    }

    public function ownerable(): MorphTo
    {
        return $this->morphTo();
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function setting(): BelongsTo
    {
        return $this->belongsTo(ServiceData::class);
    }

    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}
