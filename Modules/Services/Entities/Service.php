<?php

declare(strict_types=1);

namespace Modules\Services\Entities;

use App\Models\Traits\BlockedAt;
use App\Models\Traits\CloseAt;
use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Services\Database\factories\ServiceFactory;
use Modules\Services\Enums\ServiceProviderEnum;

class Service extends Model
{
    use BlockedAt;
    use CloseAt;
    use HasFactory;
    use SoftDeletes;
    use Uuid;

    protected $fillable = ['provider', 'token'];

    protected $guarded = ['uuid'];

    protected $hidden = ['uuid', 'pivot'];

    protected $casts = [
        'provider' => ServiceProviderEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    public function data(): HasMany
    {
        return $this->hasMany(ServiceData::class);
    }

    protected static function newFactory(): ServiceFactory
    {
        return ServiceFactory::new();
    }
}
