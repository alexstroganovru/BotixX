<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities;

use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\User\Entities\User;
use Modules\UserTeam\Enums\TeamRoleEnum;

class TeamParticipant extends Model
{
    use SoftDeletes;
    use Uuid;

    protected $fillable = ['team_id', 'user_id', 'role', 'muted_at', 'blocked_at'];

    protected $guarded = ['uuid'];

    protected $hidden = ['uuid', 'pivot'];

    protected $casts = [
        'role' => TeamRoleEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
        'muted_at' => 'datetime:d.m.Y H:i',
        'blocked_at' => 'datetime:d.m.Y H:i',
    ];

    protected $appends = ['is_muted', 'is_blocked'];

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function team(): HasOne
    {
        return $this->hasOne(Team::class);
    }

    protected function isMuted(): Attribute
    {
        return Attribute::make(get: fn () => $this->muted_at !== null);
    }

    protected function isBlocked(): Attribute
    {
        return Attribute::make(get: fn () => $this->blocked_at !== null);
    }
}
