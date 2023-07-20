<?php

declare(strict_types=1);

namespace Modules\Services\Entities;

use App\Models\BaseModel;
use App\Models\Traits\BlockedAt;
use App\Models\Traits\CloseAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Services\Database\factories\ServiceFactory;
use Modules\Services\Enums\ServiceProviderEnum;
use Modules\Task\Entities\Task;

class Service extends BaseModel
{
    use BlockedAt;
    use CloseAt;
    use HasAlias;
    use HasFactory;
    use SoftDeletes;

    public const DATA = ServiceData::class;

    public const MORPH_ALIAS = 'service';

    protected $fillable = ['provider', 'token'];

    protected $hidden = ['service_id', 'task_id'];

    protected $casts = [
        'provider' => ServiceProviderEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    public function data(): HasMany
    {
        return $this->hasMany(ServiceData::class, 'service_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'task_id');
    }

    protected static function newFactory(): ServiceFactory
    {
        return ServiceFactory::new();
    }
}
