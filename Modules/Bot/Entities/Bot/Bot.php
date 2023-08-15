<?php

declare(strict_types=1);

namespace Modules\Bot\Entities\Bot;

use App\Contracts\Model\HasLog;
use App\Models\BaseModel;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Modules\Bot\Contracts\Service\BotConfigContract;
use Modules\Bot\Database\factories\BotFactory;
use Modules\Bot\Entities\Traits\Statuses;
use Modules\Bot\Entities\Traits\Types;
use Modules\Bot\Enums\Bot\BotProviderEnum;
use Modules\User\Entities\User\User;
use Str;

class Bot extends BaseModel implements HasLog
{
    use HasAlias;
    use HasFactory;
    use HasUser;
    use SoftDeletes;
    use Statuses;
    use Types;

    public const CACHE_SETTING_TIME = (60 * 15);

    public const MORPH_ALIAS = 'bot';

    protected $fillable = ['type', 'provider'];

    protected $guarded = ['uuid', 'user_id', 'slug', 'type', 'provider'];

    protected $hidden = ['uuid', 'user_id', 'pivot'];

    protected $casts = [
        'provider' => BotProviderEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    public function dataList(): HasMany
    {
        return $this->hasMany(BotData::class, 'bot_id')->latest();
    }

    public function data(): HasOne
    {
        return $this->dataList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(BotLog::class, 'bot_id')->latest();
    }

    public function log(): HasOne
    {
        return $this->logList()->one();
    }

    public function participantList(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'bot_participants',
            'bot_id',
            'user_id',
        );
    }

    public function getConfigAttribute(): ?BotConfigContract
    {
        if (null === $configClassname = $this->type?->getConfigClass()) {
            return null;
        }

        return Cache::remember(
            'bot.'.$this->getKey().'.config',
            self::CACHE_SETTING_TIME,
            fn (): ?BotConfigContract => $configClassname::fromModel($this),
        );
    }

    protected static function boot(): void
    {
        parent::boot();

        self::creating(static function (self $model): void {
            // TODO: Add a check so that the slug does not repeat
            ! isset($model->slug) &&
            $model->slug = Str::password(length: 5, numbers: false, symbols: false);
        });
        /*
         * REMOVE IF LOOK
        self::saving(static function (self $model): void {
            // TODO: An incomprehensible error when appends adds fields to the query when adding
            unset($model->config);
        });
        */
    }

    protected static function newFactory(): BotFactory
    {
        return BotFactory::new();
    }
}
