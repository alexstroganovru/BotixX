<?php

declare(strict_types=1);

namespace Modules\UserTeam\Entities\Team\Participant;

use App\Models\BaseModel;
use App\Models\Traits\CreatedAt;
use App\Models\Traits\HasUser;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantStatusEnum;

class TeamParticipantStatus extends BaseModel
{
    use CreatedAt;
    use HasUser;

    protected $fillable = ['status'];

    protected $casts = ['status' => TeamParticipantStatusEnum::class];
}
