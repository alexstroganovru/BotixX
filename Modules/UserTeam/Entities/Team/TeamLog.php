<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Team;

use App\Models\BaseModelLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\UserTeam\Database\factories\TeamLogFactory;
use Modules\UserTeam\Enums\Team\TeamLogTypeEnum;

class TeamLog extends BaseModelLog
{
    protected $casts = ['type' => TeamLogTypeEnum::class, 'data' => 'array'];

    public function model(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    protected static function newFactory(): TeamLogFactory
    {
        return TeamLogFactory::new();
    }
}
