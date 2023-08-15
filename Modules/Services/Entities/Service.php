<?php

declare(strict_types=1);

namespace Modules\Services\Entities;

use App\Contracts\Model\HasLog;
use App\Models\BaseModel;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Modules\Services\Contracts\Data\Service\CreateServiceSettingRequestContract;
use Modules\Services\Database\factories\ServiceFactory;
use Modules\Services\Entities\Traits\Statuses;
use Modules\Services\Enums\Service\ServiceProviderEnum;
use Modules\Task\Entities\Task;

class Service extends BaseModel implements HasLog
{
    use HasAlias;
    use HasFactory;
    use HasUser;
    use SoftDeletes;
    use Statuses;

    public const CACHE_SETTING_TIME = (60 * 15);

    public const MORPH_ALIAS = 'service';

    protected $fillable = ['provider', 'token'];

    protected $hidden = ['service_id', 'task_id'];

    protected $casts = [
        'provider' => ServiceProviderEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    protected $appends = ['config'];

    public function settingList(): HasMany
    {
        return $this->hasMany(ServiceSetting::class, 'service_id')->latest();
    }

    public function setting(): HasOne
    {
        return $this->settingList()->one();
    }

    public function taskList(): HasMany
    {
        return $this->hasMany(Task::class, 'task_id')->latest();
    }

    public function task(): HasOne
    {
        return $this->taskList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(ServiceLog::class, 'service_id')->latest();
    }

    public function log(): HasOne
    {
        return $this->logList()->one();
    }

    public function getConfigAttribute(): ?CreateServiceSettingRequestContract
    {
        return Cache::remember(
            'service.'.$this->getKey().'.config',
            self::CACHE_SETTING_TIME,
            fn (): ?CreateServiceSettingRequestContract => $this->data?->setting,
        );
    }

    protected static function boot(): void
    {
        parent::boot();

        self::saving(static function (self $model): void {
            // TODO: An incomprehensible error when appends adds fields to the query when adding
            unset($model->data, $model->config);
        });
    }

    protected static function newFactory(): ServiceFactory
    {
        return ServiceFactory::new();
    }
}
