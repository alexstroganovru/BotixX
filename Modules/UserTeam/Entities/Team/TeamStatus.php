<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Team;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use Modules\UserTeam\Enums\Team\TeamStatusEnum;

class TeamStatus extends BaseModel
{
    use CreatedAt;
    use HasUser;

    protected $fillable = ['status'];

    protected $casts = ['status' => TeamStatusEnum::class];
}
