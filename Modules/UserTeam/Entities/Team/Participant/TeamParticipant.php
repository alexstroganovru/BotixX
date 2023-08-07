<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Team\Participant;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\User\Database\factories\UserFactory;
use Modules\User\Entities\User\User;
use Modules\UserTeam\Database\factories\TeamParticipantFactory;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Entities\Traits\Roles;
use Modules\UserTeam\Entities\Traits\StatusesParticipant;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

class TeamParticipant extends BaseModel
{
    use HasFactory;
    use Roles;
    use StatusesParticipant;

    protected $fillable = ['user_id', 'role'];

    protected $guarded = ['uuid', 'team_id', 'user_id'];

    protected $hidden = ['uuid', 'team_id', 'user_id', 'pivot'];

    protected $casts = [
        'role' => TeamParticipantRoleEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->latest();
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id')->latest();
    }

    protected static function newFactory(): TeamParticipantFactory
    {
        return TeamParticipantFactory::new()->has(UserFactory::new(), 'user');
    }
}
