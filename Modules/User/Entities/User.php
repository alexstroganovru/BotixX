<?php

namespace Modules\User\Entities;

use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\User\Database\factories\UserFactory;
use Modules\User\Entities\Traits\Names;

class User extends Authenticatable
{
    use HasAlias;
    use HasApiTokens;
    use HasFactory;
    use Names;
    use Notifiable;
    use SoftDeletes;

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

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }
}
