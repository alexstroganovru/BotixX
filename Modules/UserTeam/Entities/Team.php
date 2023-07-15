<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities;

use App\Models\Traits\BlockedAt;
use App\Models\Traits\CloseAt;
use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Builder;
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
    use BlockedAt;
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
        'default_role',
    ];

    protected $guarded = ['uuid', 'type', 'provider', 'provider_id'];

    protected $hidden = ['uuid', 'pivot', 'laravel_through_key'];

    protected $casts = [
        'type' => TeamRoleEnum::class,
        'provider' => TeamProviderEnum::class,
        'default_role' => TeamRoleEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    public function owner(): Builder
    {
        return $this->participant()->owner();
    }

    public function admins(): Builder
    {
        return $this->participants()->admin();
    }

    public function moderators(): Builder
    {
        return $this->participants()->moderator();
    }

    public function prompt_engineers(): Builder
    {
        return $this->participants()->prompt_engineer();
    }

    public function users(): Builder
    {
        return $this->participants()->user();
    }

    public function guests(): Builder
    {
        return $this->participants()->guest();
    }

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
