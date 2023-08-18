<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team;

use App\Data\BaseData;
use App\Enums\LanguageEnum;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamDataRequestContract;
use Modules\UserTeam\Contracts\Data\Team\TeamConfigDataContract;
use Modules\UserTeam\Enums\Team\Participant\TeamParticipantRoleEnum;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;

class CreateTeamDataRequest extends BaseData implements CreateTeamDataRequestContract
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly TeamTypeEnum $type = TeamTypeEnum::PRIVATE,
        public readonly LanguageEnum $language = LanguageEnum::EN,
        public readonly TeamParticipantRoleEnum $default_role = TeamParticipantRoleEnum::GUEST,
        public readonly ?TeamConfigDataContract $config = null,
    ) {
    }
}
