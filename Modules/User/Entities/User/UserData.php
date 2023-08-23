<?php

declare(strict_types=1);

namespace Modules\User\Entities\User;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\Language;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\User\Database\factories\UserDataFactory;
use Modules\User\Entities\Traits;

class UserData extends BaseModel
{
    use CreatedAt;
    use HasFactory;
    use Language;
    use Traits\Names;

    protected $fillable = [
        'username',

        'name',
        'lastname',
        'middlename',
    ];

    protected $guarded = ['uuid', 'owner_id', 'user_id'];

    protected $hidden = ['uuid', 'owner_id', 'user_id', 'pivot'];

    protected static function newFactory(): UserDataFactory
    {
        return UserDataFactory::new();
    }
}
