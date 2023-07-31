<?php

declare(strict_types=1);

namespace Modules\UserTeam\Data\Team;

use App\Data\BaseData;
use Modules\UserTeam\Contracts\Data\Team\CreateTeamRequestContract;
use Modules\UserTeam\Enums\Team\TeamProviderEnum;

class CreateTeamRequest extends BaseData implements CreateTeamRequestContract
{
    public function __construct(
        public readonly TeamProviderEnum $provider,
        public readonly ?string $provider_id = null,
    ) {
    }
}
