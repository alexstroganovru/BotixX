<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities;

use App\Models\BaseModel;
use App\Models\Traits\BlockedAt;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\User\Entities\User;
use Modules\UserTeam\Entities\Traits\Roles;
use Modules\UserTeam\Enums\TeamRoleEnum;

class TeamParticipant extends BaseModel
{
    use BlockedAt;
    use Roles;
    use SoftDeletes;

    protected $fillable = ['team_id', 'user_id', 'role', 'muted_at'];

    protected $guarded = ['uuid', 'team_id', 'user_id'];

    protected $hidden = ['uuid', 'team_id', 'user_id', 'pivot'];

    protected $casts = [
        'role' => TeamRoleEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
        'muted_at' => 'datetime:d.m.Y H:i',
    ];

    protected $appends = ['is_muted'];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'user_id')->latestOfMany();
    }

    public function team(): HasOne
    {
        return $this->hasOne(Team::class, 'team_id')->latestOfMany();
    }

    protected function isMuted(): Attribute
    {
        return Attribute::make(get: fn () => $this->muted_at !== null);
    }
}
