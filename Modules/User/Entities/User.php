<?php

namespace Modules\User\Entities;

use App\Models\Traits\HasAlias;
use App\Models\Traits\Language;
use App\Models\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\User\Database\factories\UserFactory;
use Modules\User\Entities\Traits\Names;
use Modules\UserTeam\Entities\TeamParticipant;

class User extends Authenticatable
{
    use HasAlias;
    use HasApiTokens;
    use HasFactory;
    use Language;
    use Names;
    use Notifiable;
    use SoftDeletes;
    use Uuid;

    public const MORPH_ALIAS = 'user';

    protected $fillable = [
        'username',

        'name',
        'lastname',
        'middlename',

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

    public function teamParticipants(): HasMany
    {
        return $this->hasMany(TeamParticipant::class, 'user_id');
    }

    public function team(): HasOneThrough
    {
        return $this->through('teamParticipants')->has('participant')->latest();
    }

    public function teams(): HasManyThrough
    {
        return $this->through('teamParticipants')->has('participants')->latest();
    }

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }
}
