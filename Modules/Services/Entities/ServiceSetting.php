<?php

declare(strict_types=1);

namespace Modules\Services\Entities;

use App\Models\BaseModel;
use App\Models\Traits\HasUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Modules\Services\Contracts\Data\Service\ServiceConfigDataContract;
use Modules\Services\Database\factories\ServiceSettingFactory;
use Modules\Services\Entities\Traits\StatusesSetting;

class ServiceSetting extends BaseModel
{
    use HasFactory;
    use HasUser;
    use SoftDeletes;
    use StatusesSetting;

    public const CACHE_SETTING_TIME = (60 * 15);

    protected $fillable = ['config'];

    protected $hidden = ['uuid', 'service_id', 'config', 'pivot'];

    protected $casts = [
        'config' => 'json',
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    protected $appends = ['setting'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id')->latest();
    }

    public function getSettingAttribute(): ?ServiceConfigDataContract
    {
        return Cache::remember(
            'service.settings.'.$this->getKey(),
            self::CACHE_SETTING_TIME,
            fn (): ?ServiceConfigDataContract => $this->getSetting(),
        );
    }

    public function getSetting(): ?ServiceConfigDataContract
    {
        return null; // TODO: Add change array to Data
    }

    protected static function boot(): void
    {
        parent::boot();

        self::saving(static function (self $model): void {
            // TODO: An incomprehensible error when appends adds fields to the query when adding
            unset($model->setting);
        });
    }

    protected static function newFactory(): ServiceSettingFactory
    {
        return ServiceSettingFactory::new();
    }
}
