<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities;

use App\Models\BaseModel;
use App\Models\Traits\BlockedAt;
use App\Models\Traits\CloseAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\Language;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Task\Entities\Traits\UsedTask;
use Modules\UserTeam\Database\factories\TeamFactory;
use Modules\UserTeam\Entities\Traits\Participants;
use Modules\UserTeam\Entities\Traits\Roles;
use Modules\UserTeam\Enums\TeamProviderEnum;
use Modules\UserTeam\Enums\TeamRoleEnum;
use Modules\UserTeam\Enums\TeamTypeEnum;

class Team extends BaseModel
{
    use BlockedAt;
    use CloseAt;
    use HasAlias;
    use HasFactory;
    use Language;
    use Participants;
    use Roles;
    use SoftDeletes;
    use UsedTask;

    public const MORPH_ALIAS = 'team';

    protected $fillable = [
        'type',

        'provider',
        'provider_id',

        'title',
        'default_role',
    ];

    protected $guarded = ['uuid', 'type', 'provider', 'provider_id'];

    protected $casts = [
        'type' => TeamTypeEnum::class,
        'provider' => TeamProviderEnum::class,
        'default_role' => TeamRoleEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    protected static function newFactory(): TeamFactory
    {
        return TeamFactory::new();
    }
}
