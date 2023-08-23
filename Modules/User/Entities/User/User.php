<?php

namespace Modules\User\Entities\User;

use App\Models\Traits\HasAlias;
use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Bot\Entities\Bot\Bot;
use Modules\Services\Entities\Service;
use Modules\Task\Entities\Task;
use Modules\User\Database\factories\UserFactory;
use Modules\User\Entities\Traits;
use Modules\UserTeam\Entities\Team\Participant\TeamParticipant;
use Modules\UserTeam\Entities\Team\Team;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;

class User extends Authenticatable
{
    use HasAlias;
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use SoftDeletes;
    use Traits\Statuses;
    use Uuid;

    public const MORPH_ALIAS = 'user';

    protected $fillable = [
        'phone',
        'email',
        'telegram_id',

        'password',
    ];

    protected $hidden = [
        'uuid',
        'pivot',
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',

        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
        'active_at' => 'datetime:d.m.Y H:i',
    ];

    public function dataList(): HasMany
    {
        return $this->hasMany(UserData::class, 'user_id')->latest();
    }

    public function data(): HasOne
    {
        return $this->dataList()->one();
    }

    public function botList(): HasMany
    {
        return $this->hasMany(Bot::class, 'user_id')->latest();
    }

    public function bot(): HasOne
    {
        return $this->botList()->one();
    }

    public function serviceList(): HasMany
    {
        return $this->hasMany(Service::class, 'user_id')->latest();
    }

    public function service(): HasOne
    {
        return $this->serviceList()->one();
    }

    public function taskList(): HasMany
    {
        return $this->hasMany(Task::class, 'user_id')->latest();
    }

    public function task(): HasOne
    {
        return $this->taskList()->one();
    }

    public function team(): HasOneThrough
    {
        return $this->hasOneThrough(
            Team::class,
            TeamParticipant::class,
            'user_id',
            'uuid',
            'uuid',
            'team_id'
        )->latest();
    }

    public function teamList(): HasManyThrough
    {
        return $this->hasManyThrough(
            Team::class,
            TeamParticipant::class,
            'user_id',
            'uuid',
            'uuid',
            'team_id'
        )->latest();
    }

    public function ownTeamList(): HasManyThrough
    {
        return $this->teamList()->where('team_participants.role', TeamParticipantRoleEnum::OWNER);
    }

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }
}
