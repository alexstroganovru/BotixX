<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Team;

use App\Contracts\Model\HasLog;
use App\Models\BaseModel;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Task\Entities\Traits\UsedTask;
use Modules\UserTeam\Database\factories\TeamDataFactory;
use Modules\UserTeam\Database\factories\TeamFactory;
use Modules\UserTeam\Entities\Traits\Participants;
use Modules\UserTeam\Entities\Traits\Roles;
use Modules\UserTeam\Entities\Traits\Statuses;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

class Team extends BaseModel implements HasLog
{
    use HasAlias;
    use HasFactory;
    use HasUser;
    use Participants;
    use Roles;
    use SoftDeletes;
    use Statuses;
    use UsedTask;

    public const MORPH_ALIAS = 'team';

    protected $fillable = ['provider', 'provider_id'];

    protected $guarded = ['uuid', 'provider', 'provider_id'];

    protected $casts = [
        'provider' => TeamProviderEnum::class,
        'created_at' => 'datetime:d.m.Y H:i',
        'updated_at' => 'datetime:d.m.Y H:i',
    ];

    public function dataList(): HasMany
    {
        return $this->hasMany(TeamData::class, 'team_id')->latest();
    }

    public function data(): HasOne
    {
        return $this->dataList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(TeamLog::class, 'team_id')->latest();
    }

    public function log(): HasOne
    {
        return $this->logList()->one();
    }

    protected static function newFactory(): TeamFactory
    {
        return TeamFactory::new()->has(TeamDataFactory::new(), 'data');
    }
}
