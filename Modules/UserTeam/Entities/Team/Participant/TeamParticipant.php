<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Team\Participant;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Traits\Roles;
use Modules\UserTeam\Entities\Traits\StatusesParticipant;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

class TeamParticipant extends BaseModel
{
    use Roles;
    use StatusesParticipant;

    protected $fillable = ['team_id', 'user_id', 'role'];

    protected $guarded = ['uuid', 'team_id', 'user_id'];

    protected $hidden = ['uuid', 'team_id', 'user_id', 'pivot'];

    protected $casts = [
        'role' => TeamParticipantRoleEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
        'muted_at' => 'datetime:d.m.Y H:i',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'user_id')->latestOfMany();
    }

    public function team(): HasOne
    {
        return $this->hasOne(Team::class, 'team_id')->latestOfMany();
    }
}
