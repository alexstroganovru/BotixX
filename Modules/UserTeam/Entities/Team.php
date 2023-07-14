<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities;

use App\Models\Traits\CloseAt;
use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\UserTeam\Database\factories\TeamFactory;
use Modules\UserTeam\Entities\Traits\Roles;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Enums\TeamRoleEnum;

class Team extends Model
{
    use CloseAt;
    use HasFactory;
    use Roles;
    use SoftDeletes;
    use Uuid;

    protected $fillable = [
        'type',
        'provider',
        'provider_id',
        'title',
    ];

    protected $guarded = ['uuid', 'type', 'provider', 'provider_id'];

    protected $hidden = ['uuid', 'pivot'];

    protected $casts = [
        'type' => TeamRoleEnum::class,
        'provider' => TeamProviderEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    public function participant(): HasOne
    {
        return $this->participants()->one();
    }

    public function participants(): HasMany
    {
        return $this->hasMany(TeamParticipant::class)->latest();
    }

    protected static function newFactory(): TeamFactory
    {
        return TeamFactory::new();
    }
}
