<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Team;

use App\Contracts\Model\HasLog;
use App\Models\BaseModel;
use App\Models\Traits\Delete;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasUser;
use App\Models\Traits\Slug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Services\Entities\Traits\UsedService;
use Modules\Task\Entities\Traits\UsedTask;
use Modules\UserTeam\Database\factories\TeamDataFactory;
use Modules\UserTeam\Database\factories\TeamFactory;
use Modules\UserTeam\Entities\Traits;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

class Team extends BaseModel implements HasLog
{
    use Delete;
    use HasAlias;
    use HasFactory;
    use HasUser;
    use Slug;
    use Traits\Participants;
    use Traits\Roles;
    use Traits\Statuses;
    use UsedService;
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
